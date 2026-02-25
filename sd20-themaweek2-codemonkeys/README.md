# MVL Framework voor de Thema week

Uitwerking Project P5
File structure:
https://www.ictshore.com/php/php-project-structure/

# Configureer de vhosts

Je kan je XAMP zo configureren dat je meerdere PHP apps kan hosten op je locale PC. De
apps kan je dan draaien op bijvoorbeeld: http://kantine.localhost/, http://app2.localhost/
Om dit zo te configureren moet je een aantal configuratie onderdelen bewerken.

## Windows

Zorg ervoor dat de Virtual host config file ingeladen wordt:

- Open Xammp
- Klik op Apache config -> Apache(httpd.conf)
- Zoek naar `Include conf/extra/httpd-vhosts.conf` en verwijder de `#` als deze vooraan deze regel aanwezig is.
- Voeg de onderstaande code toe aan de virtual host config: `C:\xampp\apache\conf\extra\httpd-vhosts.conf`

#### Belangrijke verandering. Zorg ervoor dat hij naar de public-folder van je project wijst

```
<VirtualHost *:80>
DocumentRoot "C:/xampp/htdocs"
ServerName localhost
</VirtualHost>

Listen 4005
NameVirtualHost *:4005
<VirtualHost *:80 *:4005>
    DocumentRoot "C:/xampp/apps/kantine/htdocs/public"
    ServerName kantine.localhost
    <Directory "C:/xampp/apps/kantine/htdocs/public">
        Options Indexes FollowSymLinks ExecCGI Includes

        # AllowOverride controls what directives may be placed in .htaccess files.
        # It can be "All", "None", or any combination of the keywords:
        #   Options FileInfo AuthConfig Limit
        #
        #AllowOverride None
        # since XAMPP 1.4:
        AllowOverride All

        #
        # Controls who can get stuff from this server.
        #
        Require all granted
    </Directory>
</VirtualHost>
```

- Restart Apache in de XAMP instance.
- Verplaats alle inhoud van de repository die je hebt gecloned naar: `C:/xampp/apps/kantine/htdocs`
- Open nu de `C:/xampp/apps/kantine/htdocs` in PHPStorm.
