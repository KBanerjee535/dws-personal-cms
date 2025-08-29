# Db restore from dev to staging
# Dev:

# Deb instance
wp search-replace http://3.7.93.65/dws-rahul http://3.7.93.65/dws-wp
wp search-replace http://3.7.93.65/dws-kaustavi http://3.7.93.65/dws-wp
wp search-replace http://3.7.93.65/dws-jaydeb  http://3.7.93.65/dws-wp
wp search-replace http://3.7.93.65/dws-dg-group  http://3.7.93.65/dws-wp
wp search-replace http://3.7.93.65/dws-backend  http://3.7.93.65/dws-wp
wp search-replace https://dws-aparajita.wordpress-studio.io  http://3.7.93.65/dws-wp
wp search-replace http://3.7.93.65/dws-wp  http://dws-wp.wordpress-studio.io

# Backup DB
mysqldump --defaults-extra-file="/home/ubuntu/db.conf" -u root dws > /var/www/db/dws.sql && aws s3 cp /var/www/db/dws.sql s3://itobuz-wp-dev/
# Backup images
aws s3 sync ./wp-content/uploads s3://wp-dev-dws-images/wp-content-uploads-optimized


# In Staging
# Restore DB
aws s3 sync s3://itobuz-wp-dev/  ./db --exclude "*" --include "*dws*"

# Restore images
aws s3 sync s3://wp-dev-dws-images/wp-content-uploads-optimized  ./wp-content/uploads

git pull --rebase
wp db import db/dws.sql



# Staging
# wp search-replace http://3.7.93.65/dws-wp http://34.122.18.27
wp search-replace http://dws-wp.wordpress-studio.io  https://dws.wordpress-studio.io



# Stagin Backup
wp db export db/dws.sql
aws s3 cp db/dws.sql s3://itobuz-wp-dev/dws.sql
aws s3 sync ./wp-content/uploads s3://wp-dev-dws-images/wp-content-uploads-optimized
aws s3 sync ./wp-content/plugins s3://wp-dev-dws-images/wp-content/plugins


# Restore stagin database into dev
aws s3 sync s3://itobuz-wp-dev/  ./db --exclude "*" --include "*dws*"
wp db import db/dws.sql
wp search-replace https://dws.wordpress-studio.io http://dws-wp.wordpress-studio.io
aws s3 sync s3://wp-dev-dws-images/wp-content-uploads-optimized  ./wp-content/uploads




# Local instance
wp search-replace http://3.7.93.65/dws-wp  https://localhost/dws-wp
# backup images
aws s3 sync ./wp-content/uploads s3://wp-dev-dws-images/wp-content-uploads-optimized
# restore images
aws s3 sync s3://wp-dev-dws-images/wp-content-uploads-optimized  ./wp-content/uploads
