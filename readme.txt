=== DeleteBulk ===
Contributors: worzen
Donate link: https://worzen.com/donate
Tags: bulk delete, cleanup, media cleanup, delete posts, delete pages, spam comments, unused media, duplicate files, wordpress cleanup, database cleanup
Requires at least: 6.0
Tested up to: 6.4
Requires PHP: 8.0
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

WordPress bulk deletion and cleanup tool with filtering options and safety features for managing posts, pages, media, and comments.

== Description ==

**DeleteBulk** is a WordPress plugin that provides bulk deletion functionality for posts, pages, media files, and comments. The plugin includes filtering options, confirmation dialogs, and activity logging to help manage WordPress content.

The plugin allows users to delete multiple items at once based on various criteria such as date ranges, categories, tags, and post status. It includes safety features like confirmation prompts and activity logs to track deletion operations.

= Features =

**Bulk Content Management:**
* Delete multiple posts with filtering by date range, post status, categories, tags, and author
* Remove pages with hierarchical filtering options
* Support for custom post types including WooCommerce products
* Preview functionality shows items to be deleted before confirmation
* Configurable batch processing to prevent server timeouts

**Media Cleanup:**
* Scan for unused media files not referenced in content
* Detect duplicate files based on filename and content comparison
* Identify broken database entries for missing files
* Filter media by file size and type
* Generate reports showing storage usage

**Comment Management:**
* Remove spam comments in bulk
* Filter comments by status (pending, approved, spam, trash)
* Clean up orphaned comments from deleted posts
* Filter by author email or IP address

**Safety Features:**
* Confirmation dialogs before deletion operations
* Preview mode to review items before deletion
* Activity logging with timestamps and user information
* Integration with backup plugins
* Items moved to WordPress trash when possible
* User permission checks

**Dashboard Interface:**
* Responsive design for desktop and mobile devices
* Statistics showing post counts and media usage
* Activity timeline showing cleanup history
* Progress indicators during operations
* Configurable settings for batch sizes and confirmations

= Use Cases =

The plugin can be used for:
* Cleaning up old posts, drafts, and revisions
* Removing outdated content
* Managing seasonal content
* Maintaining content quality standards

* Website optimization and maintenance
* Reducing hosting storage usage
* Regular site cleanup routines

* Development and staging site cleanup
* Removing test data and placeholder content
* Database optimization before site launches

* Content management and organization
* Media library optimization
* Comment moderation and cleanup

= Safety Features =

The plugin includes safety measures:

**Before Operations:**
- Content analysis and scanning
- Dependency detection for content relationships
- User permission validation

**During Operations:**
- Confirmation dialogs with operation summaries
- Progress monitoring
- Batch processing to prevent server timeouts

**After Operations:**
- Activity logs with timestamps and user information
- Recovery information when applicable
- Operation results and statistics
== Installation ==

= Automatic Installation =

1. Log in to your WordPress admin dashboard and navigate to **Plugins > Add New**
2. Search for "DeleteBulk" in the search box
3. Click **Install Now** when you find the plugin
4. Click **Activate Plugin** after installation completes
5. Access the plugin through **DeleteBulk** in your admin menu

= Manual Installation =

1. Download the plugin zip file
2. Navigate to **Plugins > Add New > Upload Plugin** in your WordPress admin
3. Choose the downloaded zip file and click **Install Now**
4. Click **Activate Plugin** after installation
5. Access the plugin through **DeleteBulk** in your admin menu

= FTP Installation =

1. Extract the plugin files on your computer
2. Upload the `deletebulk` folder to your `/wp-content/plugins/` directory via FTP
3. Log in to WordPress admin and navigate to **Plugins > Installed Plugins**
4. Find DeleteBulk and click **Activate**

= Setup =

1. Navigate to **DeleteBulk** in your admin menu
2. Review your site's content statistics
3. Configure settings for batch sizes and confirmation levels
4. Test with a small operation to familiarize yourself with the interface

== Frequently Asked Questions ==

= Is DeleteBulk safe to use on my live website? =

DeleteBulk includes safety features designed for production websites:

* Confirmation dialogs with operation summaries
* Preview mode to see what will be deleted before action
* Items moved to WordPress trash when possible for recovery
* Activity logging with timestamps and operation details
* Backup integration reminders

We recommend starting with small test operations and maintaining recent backups.

= Can I recover content after using DeleteBulk? =

Recovery options depend on the type of deletion:

**Trash Recovery:**
* Content moved to WordPress trash can be restored from Posts > Trash, Pages > Trash, etc.
* Media files moved to trash can be restored from Media > Library > Trash
* Comments moved to trash can be restored from Comments > Trash

**Backup Recovery:**
* For permanent deletions, content can be restored from site backups
* Activity logs show what was deleted and when for reference

= Will DeleteBulk affect my website's performance? =

The plugin is designed to minimize performance impact:

**During Operations:**
* Batch processing prevents server overload
* Operations run in controlled batches to prevent timeouts
* Memory-efficient processing for large datasets

**After Cleanup:**
* Reduced database size can improve query performance
* Fewer files mean faster backups
* Optimized media library improves admin area speed

**Plugin Impact:**
* Only loads when actively being used
* No frontend impact - admin-focused only
* Minimal database footprint

= How does the preview functionality work? =

The preview feature shows:
* Exact titles, dates, and metadata for items to be deleted
* View attached media files and their relationships
* Check categories, tags, and custom taxonomy assignments
* Review custom field values and post meta information
* Identify content relationships and dependencies
* Confirm item counts match expectations

= Does DeleteBulk work with WooCommerce and other plugins? =

DeleteBulk is compatible with popular WordPress plugins:

* WooCommerce - Manage products and customer data
* Advanced Custom Fields (ACF) - Filter by custom field values
* Custom Post Type UI - Support for all custom post types
* Popular SEO plugins - Yoast SEO, Rank Math, All in One SEO
* Backup plugins - UpdraftPlus, BackWPup, Duplicator

= What types of media files can DeleteBulk clean up? =

DeleteBulk handles all WordPress media types:

* Image files: JPEG, PNG, GIF, WebP, SVG, BMP, TIFF
* Video files: MP4, AVI, MOV, WMV, FLV, WebM
* Audio files: MP3, WAV, OGG, M4A, WMA
* Document files: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX
* Archive files: ZIP, RAR, and other formats
* Any file type supported by WordPress

The plugin can detect:
* Files not referenced in content, widgets, or theme settings
* Duplicate files with identical content
* Broken database entries for missing files
* Oversized files consuming storage space

= How do I handle large websites? =

For large websites with many posts:

* Use batch processing to prevent server timeouts
* Configure appropriate batch sizes based on hosting capabilities
* Use preview mode to understand the scope of operations
* Perform large cleanups during low-traffic periods
* Monitor progress using activity logs

= Can I schedule automatic cleanups? =

Currently, DeleteBulk focuses on manual operations for safety. All cleanup operations require manual approval and confirmation.

= What are the hosting requirements? =

**Minimum Requirements:**
* WordPress 6.0 or higher
* PHP 8.0 or higher
* Memory limit: 128MB minimum (256MB+ recommended for large sites)
* Execution time: 60 seconds minimum
* MySQL 5.6+ or MariaDB 10.0+

**Hosting Compatibility:**
* Works with shared hosting, VPS, dedicated servers
* Compatible with managed WordPress hosting
* Supports cloud hosting platforms

== Screenshots ==

1. Dashboard overview showing site statistics and cleanup opportunities
2. Bulk posts management with filtering options
3. Media cleanup interface showing unused and duplicate files
4. Comment management system for spam and orphaned comments
5. Activity timeline showing cleanup operation history
6. Settings panel for configuring batch sizes and safety features
7. Confirmation dialogs with operation summaries
8. Progress monitoring during cleanup operations
9. Preview mode showing items to be deleted
10. Help center with documentation and support resources

== Changelog ==

= 1.0.0 =
* Initial release
* Bulk deletion for posts, pages, and custom post types
* Media cleanup functionality for unused and duplicate files
* Comment management and spam removal
* Safety features with confirmation dialogs and preview mode
* Activity logging and progress monitoring
* Responsive dashboard interface
* Support for custom post types and popular plugins

== Upgrade Notice ==

= 1.0.0 =
Initial release of DeleteBulk. Create a full site backup before installation and start with small test operations to familiarize yourself with the features.
