<?php
/**
 * @file plugins/generic/registrationFields/RegistrationFieldsPlugin.inc.php
 *
 * Copyright (c) 2026 Indaka Barody
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @class RegistrationFieldsPlugin
 * @ingroup plugins_generic_registrationFields
 *
 * @brief Plugin class for the Registration Fields plugin.
 * Extends the user registration form with customizable fields.
 */

import('lib.pkp.classes.plugins.GenericPlugin');

class RegistrationFieldsPlugin extends GenericPlugin
{
    /**
     * Register the plugin, if enabled.
     *
     * @param string $category Plugin category.
     * @param string $path Plugin path.
     * @param int|null $mainContextId Context ID (optional).
     * @return bool True if registration was successful.
     */
    public function register($category, $path, $mainContextId = null)
    {
        $success = parent::register($category, $path, $mainContextId);
        if ($success && $this->getEnabled()) {
            HookRegistry::register('TemplateManager::display', [$this, 'handleTemplateDisplay']);
            HookRegistry::register('registrationform::readuservars', [$this, 'readRegistrationVars']);
            HookRegistry::register('registrationform::execute', [$this, 'executeRegistration']);
            HookRegistry::register('registrationform::validate', [$this, 'validateRegistration']);
            HookRegistry::register('userdao::getAdditionalFieldNames', [$this, 'getAdditionalFieldNames']);
        }
        return $success;
    }

    /**
     * Get the display name of this plugin.
     *
     * @return string
     */
    public function getDisplayName()
    {
        return __('plugins.generic.registrationFields.displayName');
    }

    /**
     * Get the description of this plugin.
     *
     * @return string
     */
    public function getDescription()
    {
        return __('plugins.generic.registrationFields.description');
    }

    /**
     * Get the available management actions for this plugin.
     *
     * @param PKPRequest $request
     * @param array $actionArgs
     * @return array
     */
    public function getActions($request, $actionArgs)
    {
        $actions = parent::getActions($request, $actionArgs);
        if (!$this->getEnabled()) {
            return $actions;
        }
        $router = $request->getRouter();
        import('lib.pkp.classes.linkAction.request.AjaxModal');
        $linkAction = new LinkAction('settings', new AjaxModal($router->url($request, null, null, 'manage', null, ['verb' => 'settings', 'plugin' => $this->getName(), 'category' => 'generic']), $this->getDisplayName()), __('manager.plugins.settings'), null);
        array_unshift($actions, $linkAction);
        return $actions;
    }

    /**
     * Manage the plugin settings form.
     *
     * @param array $args
     * @param PKPRequest $request
     * @return JSONMessage|string
     */
    public function manage($args, $request)
    {
        switch ($request->getUserVar('verb')) {
            case 'settings':
                $this->import('RegistrationFieldsSettingsForm');
                $form = new RegistrationFieldsSettingsForm($this);
                if (!$request->getUserVar('save')) {
                    $form->initData();
                    return new JSONMessage(true, $form->fetch($request));
                }
                $form->readInputData();
                if ($form->validate()) {
                    $form->execute();
                    return new JSONMessage(true);
                }
        }
        return parent::manage($args, $request);
    }

    /**
     * Handle the template display hook to inject custom fields.
     *
     * @param string $hookName
     * @param array $args
     * @return bool
     */
    public function handleTemplateDisplay($hookName, $args)
    {
        $templateMgr = &$args[0];
        $template = &$args[1];

        if ($template == 'frontend/pages/userRegister.tpl') {
            $templateMgr->registerFilter('output', [$this, 'registrationFilter']);
        }
        return false;
    }

    /**
     * Output filter to inject the custom registration fields into the HTML.
     *
     * @param string $output The rendered template output.
     * @param TemplateManager $templateMgr
     * @return string Modified template output.
     */
    public function registrationFilter($output, $templateMgr)
    {
        $request = Application::get()->getRequest();
        $context = $request->getContext();
        if ($context != null) {
            if (preg_match('/<div class="country">.*?<\/div>/s', $output, $matches, PREG_OFFSET_CAPTURE)) {
                $match = $matches[0][0];
                $offset = $matches[0][1];

                $label = $this->getSetting($context->getId(), 'phoneFieldLabel');
                if (!$label) {
                    $label = 'plugins.generic.registrationFields.phone';
                }
                $description = $this->getSetting($context->getId(), 'phoneFieldDescription');
                $isRequired = $this->getSetting($context->getId(), 'phoneFieldRequired');

                $templateMgr->assign([
                    'phoneFieldLabel' => $label,
                    'phoneFieldDescription' => $description,
                    'phoneFieldRequired' => $isRequired,
                    'phone' => $request->getUserVar('phone'),
                ]);

                $newOutput = substr($output, 0, $offset);
                $newOutput .= $templateMgr->fetch($this->getTemplateResource('phoneField.tpl'));
                $newOutput .= substr($output, $offset);
                $output = $newOutput;
                $templateMgr->unregisterFilter('output', [$this, 'registrationFilter']);
            }
        }
        return $output;
    }

    /**
     * Hook to read user submitted variables from the registration form.
     *
     * @param string $hookName
     * @param array $args
     * @return bool
     */
    public function readRegistrationVars($hookName, $args)
    {
        $vars = &$args[1];
        $vars[] = 'phone';
        return false;
    }

    /**
     * Hook to save the user data when the registration form is executed.
     *
     * @param string $hookName
     * @param array $args
     * @return bool
     */
    public function executeRegistration($hookName, $args)
    {
        $form = &$args[0];
        $user = $form->user;
        // readUserVars adds it to $form->_data which can be fetched by getData()
        $phone = $form->getData('phone');
        if ($phone !== null) {
            $user->setData('phone', $phone);
        }
        return false;
    }

    /**
     * Hook to validate the custom fields in the registration form.
     *
     * @param string $hookName
     * @param array $args
     * @return bool
     */
    public function validateRegistration($hookName, $args)
    {
        $form = &$args[0];
        $context = Application::get()->getRequest()->getContext();
        if ($context) {
            $isRequired = $this->getSetting($context->getId(), 'phoneFieldRequired');
            if ($isRequired) {
                $phone = $form->getData('phone');
                if (trim((string) $phone) === '') {
                    $form->addError('phone', __('plugins.generic.registrationFields.phoneRequired'));
                }
            }
        }
        return false;
    }

    /**
     * Hook to define additional field names to be stored in the user_settings table.
     *
     * @param string $hookName
     * @param array $args
     * @return bool
     */
    public function getAdditionalFieldNames($hookName, $args)
    {
        $fields = &$args[1];
        $fields[] = 'phone';
        return false;
    }
}
