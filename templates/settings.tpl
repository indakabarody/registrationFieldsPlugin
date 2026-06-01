<script>
	$(function() {
		$('#registrationFieldsSettingsForm').pkpHandler('$.pkp.controllers.form.AjaxFormHandler');
	});
</script>

<form class="pkp_form" id="registrationFieldsSettingsForm" method="POST" action="{url router=$smarty.const.ROUTE_COMPONENT op="manage" category="generic" plugin=$pluginName verb="settings" save=true}">
	{csrf}
	{include file="controllers/notification/inPlaceNotification.tpl" notificationId="registrationFieldsSettingsNotification"}

	{fbvFormArea id="registrationFieldsSettings"}
		{fbvFormSection title="plugins.generic.registrationFields.settings.phoneFieldLabel"}
			{fbvElement type="select" id="phoneFieldLabel" from=$phoneLabelOptions selected=$phoneFieldLabel translate=false}
		{/fbvFormSection}
		{fbvFormSection title="plugins.generic.registrationFields.settings.phoneFieldDescription"}
			{fbvElement type="text" id="phoneFieldDescription" value=$phoneFieldDescription}
		{/fbvFormSection}
		{fbvFormSection list="true"}
			{fbvElement type="checkbox" id="phoneFieldRequired" value="1" checked=$phoneFieldRequired label="plugins.generic.registrationFields.settings.phoneFieldRequired"}
		{/fbvFormSection}
	{/fbvFormArea}
	{fbvFormButtons id="registrationFieldsSettingsFormSubmit" submitText="common.save" hideCancel=true}
</form>
