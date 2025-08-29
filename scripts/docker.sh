wp core download --allow-root
wp db import db/dws.sql --allow-root
wp search-replace https://dws.wordpress-studio.io http://localhost --allow-root

