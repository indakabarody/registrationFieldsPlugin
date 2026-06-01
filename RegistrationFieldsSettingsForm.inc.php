<?php
/**
 * @file plugins/generic/registrationFields/RegistrationFieldsSettingsForm.inc.php
 *
 * Copyright (c) 2026 Indaka Barody
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @class RegistrationFieldsSettingsForm
 * @ingroup plugins_generic_registrationFields
 *
 * @brief Form for journal managers to modify Registration Fields plugin settings.
 */

import('lib.pkp.classes.form.Form');

class RegistrationFieldsSettingsForm extends Form
{
    /** @var RegistrationFieldsPlugin The plugin associated with this form */
    public $plugin;

    /**
     * Constructor
     *
     * @param RegistrationFieldsPlugin $plugin The plugin instance.
     */
    public function __construct($plugin)
    {
        parent::__construct($plugin->getTemplateResource('settings.tpl'));
        $this->plugin = $plugin;
        $this->addCheck(new FormValidatorPost($this));
        $this->addCheck(new FormValidatorCSRF($this));
    }

    /**
     * Initialize form data from plugin settings.
     */
    public function initData()
    {
        $context = Application::get()->getRequest()->getContext();
        $this->setData('phoneFieldLabel', $this->plugin->getSetting($context->getId(), 'phoneFieldLabel'));
        $this->setData('phoneFieldDescription', $this->plugin->getSetting($context->getId(), 'phoneFieldDescription'));
        $this->setData('phoneFieldRequired', $this->plugin->getSetting($context->getId(), 'phoneFieldRequired'));
        parent::initData();
    }

    /**
     * Assign form data to user-submitted data.
     */
    public function readInputData()
    {
        $this->readUserVars(['phoneFieldLabel', 'phoneFieldDescription', 'phoneFieldRequired']);
        parent::readInputData();
    }

    /**
     * Fetch the form.
     *
     * @copydoc Form::fetch()
     * @param PKPRequest $request
     * @param string $template
     * @param bool $display
     * @return string Form HTML.
     */
    public function fetch($request, $template = null, $display = false)
    {
        $templateMgr = TemplateManager::getManager($request);
        $templateMgr->assign('pluginName', $this->plugin->getName());
        $templateMgr->assign('phoneLabelOptions', [
            'plugins.generic.registrationFields.phone' => __('plugins.generic.registrationFields.phone'),
            'plugins.generic.registrationFields.phoneWhatsapp' => __('plugins.generic.registrationFields.phoneWhatsapp'),
        ]);
        return parent::fetch($request, $template, $display);
    }

    /**
     * Save the plugin settings.
     *
     * @param mixed ...$functionArgs
     * @return mixed
     */
    public function execute(...$functionArgs)
    {
        $context = Application::get()->getRequest()->getContext();
        $this->plugin->updateSetting($context->getId(), 'phoneFieldLabel', $this->getData('phoneFieldLabel'));
        $this->plugin->updateSetting($context->getId(), 'phoneFieldDescription', $this->getData('phoneFieldDescription'));
        $this->plugin->updateSetting($context->getId(), 'phoneFieldRequired', $this->getData('phoneFieldRequired') ? true : false, 'bool');

        import('classes.notification.NotificationManager');
        $notificationMgr = new NotificationManager();
        $notificationMgr->createTrivialNotification(Application::get()->getRequest()->getUser()->getId(), NOTIFICATION_TYPE_SUCCESS, ['contents' => __('common.changesSaved')]);

        return parent::execute(...$functionArgs);
    }
}
