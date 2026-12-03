# Deployment Guide

## Local Deployment (XAMPP)

1. Install XAMPP.
2. Start Apache and MySQL.
3. Copy the project into htdocs.
4. Open phpMyAdmin.
5. Import database/schema.sql.
6. Configure database credentials.
7. Open the project using localhost.

## Live Deployment (CloudPanel)

1. Create a website in CloudPanel.
2. Configure the PHP version.
3. Upload the project using SFTP.
4. Create a MySQL database.
5. Import schema.sql.
6. Configure database credentials outside the public document root.
7. Install Let's Encrypt SSL.
8. Enable HTTPS.
9. Test all pages.

## Smoke Test

- [ ] Homepage loads.
- [ ] Database connection works.
- [ ] User records display.
- [ ] No PHP errors.
- [ ] HTTPS works.
- [ ] Mobile layout works.

## Performance Budget

- [ ] Performance score: 90+
- [ ] Images optimized.
- [ ] JavaScript deferred.
- [ ] Compression enabled.
- [ ] No unnecessary database queries.