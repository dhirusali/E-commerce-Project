# 1. Upgrade and compile Magento
sudo php bin/magento setup:upgrade
sudo php bin/magento setup:di:compile

# 4. Deploy static content, clear & flush caches
sudo php bin/magento setup:static-content:deploy -f
sudo php bin/magento index:reindex
sudo php bin/magento cache:clean
sudo php bin/magento cache:flush

# 5. Set proper permissions (development only)
sudo chmod -R 777 var generated pub
                    
            