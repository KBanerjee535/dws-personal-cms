email=sneh@itobuz.com
tkn=c4fdc54adb2780820f3d16d33ecf47a79ead7
domain=wordpress-studio.io

zone=$(curl -s -X GET "https://api.CloudFlare.com/client/v4/zones?name=${domain}&status=active&page=1&per_page=20&order=status&direction=desc&match=all" \
-H "X-Auth-Email: ${email}" \
-H "X-Auth-Key: ${tkn}" \
-H "Content-Type: application/json")
echo ${zone:18:32}
zone=${zone:18:32}

curl -X DELETE "https://api.CloudFlare.com/client/v4/zones/${zone}/purge_cache" \
-H "X-Auth-Email: ${email}" \
-H "X-Auth-Key: ${tkn}" \
-H "Content-Type: application/json" \
--data '{"purge_everything":true}'

curl -X PATCH "https://api.cloudflare.com/client/v4/zones/${zone}/settings/development_mode" \
     -H "X-Auth-Email: ${email}" \
     -H "X-Auth-Key: ${tkn}" \
     -H "Content-Type: application/json" \
     --data '{"value":"on"}'

unset zone email tkn domain
