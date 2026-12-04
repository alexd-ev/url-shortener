# URL Shortener
## Overview
My url shortener project assisted in learning PHP. It uses the Apache web server with docker, with AWS Elastic Container Service (ECS) and AWS Elastic Beanstalk deployment options. It simply shortens a URL passed in to six random characters and records the number of times visited.

### Web page
![URL shortener web page](images/url-shortener-web-page.png)

## Technical Specification
An example is shown on an Ubuntu virtual server on how to run the website locally using just [PHP](https://www.php.net/) and [Apache](https://httpd.apache.org/) installed. See [Running the code Remotely](#remotely-using-docker) for running the web application using the [Docker Engine](https://docs.docker.com/engine/install/). And see [AWS Deployment](docs/aws-deployment.md) for AWS ECS and AWS Elastic Beanstalk deployment options.

First install Apache and PHP (bundles the lib apache2 module):
```bash
sudo apt install apache2 -y
sudo apt install php -y
```
This already enables the PHP apache2 modules and starts the Apache server, then set write permissions temporarily to upload the code in the web root folder:
```bash
sudo chmod -R 777 /var/www/html/
```
The easiest way to upload the code is through `git`:
```bash
git clone https://github.com/alexd-ev/url-shortener.git /var/www/html/url-shortener/
```
Revert the write permissions for security:
```bash
sudo chmod -R 775 /var/www/html/
```
Allow Apache to write to the project directory to store the shortened URLs:
```bash
sudo chown -R www-data:www-data /var/www/html/url-shortener/
```
Enable the Apache rewrite module so shortened URLs can be accessed without query parameters:
```bash
sudo a2enmod rewrite
sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf
sudo systemctl restart apache2
```
Go to: http://localhost/url-shortener/

## Project Structure
```
url-shortener/
├── .ebextensions/
│   └── 01-permissions.config               - Instance permissions configuration
├── docs/
│   └── aws-deployment.md                   - AWS Deployment documentation
├── images/
│   └── url-shortener-web-page.png          - Web page screenshot
├── src/main/
├── .htaccess                               - Apache rewrite configuration
├── Dockerfile                              - Docker image configuration
├── Dockerrun.aws.json                      - Amazon Elastic Beanstalk configuration
├── index.php                               - Main application entrypoint
├── LICENSE                                 - GPL-3.0 licence
├── README.md                               - Documentation
├── redirect.php                            - Long URL redirecting logic
├── storage.php                             - JSON short URL saving and retrieving
└── view.php                                - User interface HTML markup
```

## Remotely using Docker
Start Docker engine, then build the image:
```bash
docker build -t url-shortener:1.0.0 .
```
Then run the Docker container mounting a volume for persistent shortened URL storage:
```bash
docker run -p 80:80 -v url_data:/var/www/html/data url-shortener:1.0.0
```
Go to: Go to: http://localhost/url-shortener/

# Author
`alexd-ev` (Alex Davidson)

Copyright Alex Davidson (c) 2026
