Changelog
=========

1.9.0 (Unreleased)
------------------
- Fix: The legal gate allows the password confirmation of the core 1.20 (`user/sudo`), asked before the account deletion (humhub/humhub#8742)
- Enh: The personal data export is a group of "My Data" in the "Security & Privacy" account settings of the core 1.20, and the legal gate allows the moved account deletion (humhub/humhub#8611)
- Enh: Cards instead of Bootstrap 3 panels of the core 1.20 (humhub/humhub#8777)
- Enh: Colour tokens of the core 1.20 instead of the deprecated ones (humhub/humhub#8707)
- Enh: Compatibility with the core picker that replaces Select2 (humhub/humhub#8677)
- Enh: Deprecated `ui` classes and icon names replaced by the 1.20 ones and Tabler icons

1.8.2 (Unreleased)
-------------------------
- Fix #109: Fix position of the checkboxes on the registration form
- Fix: Expired user data export packages were never deleted
- Enh: The manual lists only the modules that actually add data to the user data export

1.8.1 (October 13, 2026)
------------------------
- Fix #124: Reset confirmation now re-evaluates running sessions (`GateManager::invalidate()`)
- Fix #123: Settings saved without validation; Reset and export request/delete now require POST; Unknown page key caused a 500 error

1.8.0 (July 16, 2026)
---------------------
- Enh: Migrated the request interception to the core user gate system (`LegalGate`, requires humhub/humhub#8291) — deterministic ordering towards other intercepting modules (password change → 2FA → legal), the hardcoded whitelist of other modules' routes is gone
- Enh: Publishing or changing legal pages now re-evaluates all running sessions (`GateManager::invalidate()`) — previously updated terms only reached logged-in users after a re-login (per-session `legalModuleChecked` flag, now removed)
- Enh: Added a functional test suite (`LegalGateCest`)

1.7.0 (June 5, 2026)
--------------------
- Enh #115: Update for HumHub 1.19

1.6.3 (Unreleased)
------------------
- Enh: Automated code refactoring for HumHub 1.18 using Rector

1.6.2 (May 28, 2026)
--------------------
- Enh #116: Set max version
- Fix #117: Clean up empty (deleted/obsolete) records from personal export data

1.6.1 (May 18, 2026)
--------------------
- Fix #75: Update module resources path
- Enh #105: Improved Module Test GitHub Actions
- Enh #106: Implemented `module-coding-standards`
- Enh #113: Remove deprecations
- Enh #114: Support export user for new file storage
- Fix: Allow non-system-admin users with `ManageUsers` permission to create users from the admin back-office

1.6.0 (July 26, 2025)
---------------------
- Fix #102: Update test user passwords
- Enh #101: Migration to Bootstrap 5 for HumHub 1.18

1.5.0 (March 13, 2025)
----------------------
- Fix #96: Fix registration form verifying

1.4.3 (March 10, 2025)
----------------------
- Fix #85: Fix downloading of large user export data file
- Enh #90: Use PHP CS Fixer
- Fix #95: Fix Color Variables for Cookie Consent Box

1.4.2 (September 13, 2024)
--------------------------
- Fix #74: Save datetime of last update of a page
- Fix #80: Remove module name translation
- Enh #83: Replace theme variables with CSS variables
- Enh #77: Added "Export your user data" feature 

1.4.1 (November 28, 2023)
-------------------------
- Enh #64: Tests for `next` version
- Fix #65: Fix hiding of the cookie consent window

1.4.0 (June 27, 2023)
---------------------
- Fix #59: Changed HumHub v1.14 deprecated methods 
- Enh #62: Show legal pages to check just after saving the configuration

1.3.3 (January 24, 2023)
------------------------
- Fix #58: LDAP login user auto registration broken

1.3.2 (November 18, 2022)
-------------------------
- Fix #57: Fix accept terms by admins

1.3.1 (November 16, 2022)
---------------------
- Enh #38: Not require registration checks on admin user creation
- Fix #56: Support for REST API requests

1.3.0 (July 19, 2022)
---------------------
- Fix #49: After accepting page, user should be redirected to the `Yii::$app->user->getReturnUrl()` URL.
- Fix #51: Improved "Back" button
- Enh #60: Optional notice for external links in Posts and Comments

1.2.4 (February 23, 2022)
------------------------
- Enh #45: Use longtext for page content

1.2.3 (February 1, 2022)
------------------------
- Fix #41: Allow file includes
- Fix #42: Fix reset confirmations with enabled cache
- Fix #187: Avoid endless loop with module "termsbox"

1.2.2 (August 26, 2021)
-----------------------
- Fix: Allow changing password if required before being able to access the platform
- Fix: French translation for 'I am older than {age} years'
- Enh #37: Update logout link to POST method

1.2.1  (April 13, 2021)
-----------------------
- Enh: Replace depreciated MarkdownField widget with new RichTextField widget
- Enh: Add an option to show legal pages in full screen after account creation ([#23](https://github.com/humhub-contrib/legal/issues/23))
- Enh: Add missing translations (automatic from Google translation)
- Fix: If age verification was disabled and an admin enable it, do not hide Humhub menu in the module configuration for admin not have age verification checked

1.1.4  (February 17, 2021)
--------------------------
- Fix: Infinite redirect with 2FA module
- Enh: Make minimum age configurable ([#10](https://github.com/humhub-contrib/legal/issues/10))
- Fix: Problem with REST API module
- Enh: Updated translations

1.1.4  (February 17, 2021)
--------------------------
- Fix: Infinite redirect with 2FA module
- Enh: Make minimum age configurable ([#10](https://github.com/humhub-contrib/legal/issues/10))
- Fix: Problem with REST API module
- Enh: Updated translations

1.1.2  (August 4, 2020)
-------------------------
- Fix #8: 1.6 controller support
- Enh: Updated translations

1.1.1  (April 20, 2020)
-------------------------
- Enh: 1.5 defer support
- Enh: Added script nonce support

1.1.0  (February 5, 2020)
-------------------------
- Enh: Updated translations
- Enh: Use updated language codes
- Enh: Increased min. Humhub Version to 1.4

1.0.9  (October 2, 2019)
------------------------
- Fix #3: Registration form checkboxes links
- Enh: Updated translations

1.0.8  (July 10, 2018)
-----------------------
- Fix: Added max-height for cookie content + button white space wrap

1.0.7  (July 10, 2018)
-----------------------
- Fix: LDAP Sync issues

1.0.6  (July 5, 2018)
-----------------------
- Fix: LDAP Sync issues

1.0.5  (June 5, 2018)
-----------------------
- Fix: Swapped registration check labels

1.0.4  (May 23, 2018)
-----------------------
- Enh: Added module screenshots

1.0.2  (May 15, 2018)
-----------------------
- Fix: Removed debug statement

1.0.1  (May 15, 2018)
-----------------------
- Fix: Event methods not method call

1.0.0  (May 15, 2018)
-----------------------
- Enh: Initial release
