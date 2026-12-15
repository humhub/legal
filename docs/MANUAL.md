# Manual

## Modules that support user data export

- [Wiki](https://github.com/humhub/wiki)

Other modules can add their data to the package through the event `ExportService::EVENT_COLLECT_USER_DATA`.

Please note that the "Export your data" feature only works if the [RESTful API](https://github.com/humhub/rest) module is enabled. By default, it exports the following data from the database:
- User data
- Posts
- Comments
- Likes
- Files (physical files are also attached to the ZIP archive in the `/uploads/` folder)
