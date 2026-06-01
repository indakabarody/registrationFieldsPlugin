# Registration Fields Plugin for OJS 3.3

**Version**: 1.0.0.0  
**Author**: Indaka Barody  
**Copyright**: 2026  

## Description
This plugin adds customizable fields to the Open Journal Systems (OJS) 3.3 registration form. The current implementation adds a configurable phone number field that users can fill in during registration, positioned cleanly between the Affiliation and Country fields.

## Features
- Displays a phone number field on the registration form, positioned above the "Country" field and below the "Affiliation" field.
- The label for the phone field can be customized (e.g., "Phone" or "Phone / WhatsApp").
- A customizable description (automatically wrapped in a `<small>` tag) can be displayed below the field for user guidance.
- Configurable validation to make the field either Mandatory (Required) or Optional.
- The phone number is stored in the database (`user_settings`) under the key `phone`.
- Fully localized in English (`en_US`) and Indonesian (`id_ID`). Both `.xml` and `.po` files are provided.

## Installation
1. Upload or copy the `registrationFieldsPlugin` folder into the `plugins/generic/` directory of your OJS installation.
2. Log in as a Site Administrator or Journal Manager.
3. Go to **Settings > Website > Plugins > Generic Plugins**.
4. Find **Registration Fields Plugin** and enable it by checking the box next to it.

## Configuration
1. After enabling the plugin, click on the **Settings** link under the plugin name.
2. Select the desired **Phone Field Label** from the dropdown options.
3. Enter a **Phone Field Description** if you want to provide extra instructions to users (the text will be wrapped automatically in a `<small>` tag).
4. Check or uncheck **Phone Field Required** to toggle whether the field is mandatory.
5. Click **Save**.

## Support and Modifications
The plugin's template injections use OJS hooks. If the field needs to appear on the user profile as well, modifications can be made by hooking into `TemplateManager::display` for the `userProfileForm.tpl` in the future.
