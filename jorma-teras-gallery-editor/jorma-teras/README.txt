RAKENNUS JORMA TERÄS OY — local XAMPP demo
1. Back up the existing website, database and C:\xampp\jorma_private. Move the old website outside htdocs before extracting the new jorma-teras folder.
2. Start Apache and MySQL. For a fresh database import schema.sql in phpMyAdmin. Existing requests and images are retained; old admin/gallery tables are not deleted.
3. PHP: upload_max_filesize=5M, post_max_size=32M, max_file_uploads=20; enable pdo_mysql, fileinfo, mbstring. Restart Apache after changes.
4. Open http://localhost/jorma-teras/. Test the form with and without images. View requests and request_images in phpMyAdmin. Private image files are in C:\xampp\jorma_private; match filename to request_images.
5. Gallery editor: enable GD in php.ini (extension=gd), restart Apache. Run C:\xampp\php\php.exe C:\xampp\htdocs\jorma-teras\set_gallery_password.php and choose a password. Open http://localhost/jorma-teras/gallery_edit.php to replace any of three JPG images. No full admin panel or email delivery.
Local demo only. Before publishing configure HTTPS, restricted DB credentials, privacy/retention policy, backups and robust rate limiting.
