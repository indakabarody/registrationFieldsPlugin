<div class="phone">
	<label>
		<span class="label">
			{translate key=$phoneFieldLabel}
			{if $phoneFieldRequired}
				<span class="required" aria-hidden="true">*</span>
				<span class="pkp_screen_reader">
					{translate key="common.required"}
				</span>
			{/if}
		</span>
		<input type="text" name="phone" id="phone" value="{$phone|default:""|escape}" maxlength="32" {if $phoneFieldRequired}required="required" aria-required="true"{/if}>
	</label>
	{if $phoneFieldDescription}
		<small>{$phoneFieldDescription|escape}</small>
	{/if}
</div>
