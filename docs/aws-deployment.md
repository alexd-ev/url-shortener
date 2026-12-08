# URL Shortener With AWS Deployment

## Technical Specification
For deployment using the AWS Management Console is preferred, but some steps require using the [AWS CLI](https://docs.aws.amazon.com/cli/latest/userguide/getting-started-install.html). For ECS, if the service restarts, the URLs data file will be deleted because the container was temporary, attaching Amazon Elastic File System (EFS) would be a solution to persist the data.

## Amazon ECS
ECS requires the Docker image to be uploaded to a registry. For this example AWS Elastic Container Registry (ECR) will be used. Create a private repository and set a name. Copy the URI for the created registry. The next step is to authenticate Docker to ECR. This needs the AWS CLI.
First configure the region and login:
```bash
aws configure set region <your_region>
aws login
```
Then authenticate:
```bash
aws ecr get-login-password --region <your_region> | docker login --username AWS --password-stdin <your_copied_repository_uri>
```
In order for ECR to know which repository we are pushing the image to, tag the image with the copied URI. This assumes [Running the code Remotely](../README.md#remotely-using-docker) first:
```bash
docker tag url-shortener:1.0.0 <your_copied_repository_uri>:1.0.0
```
Now can push app image to ECR:
```bash
docker push <your_copied_repository_uri>:1.0.0
```
Next create an ECS cluster using the express mode. Express mode automatically configures the task definition for Fargate for automatically scaling and managing instances and also creates a load balancer for the service. Upload the ECR image that has been pushed. Finally, in additional configurations give the cluster a name, and for the compute choose 0.25 vCPU and 0.5 GB memory as it is enough for this small footprint web app.

Go to the service public URL.

## Amazon Elastic Beanstalk
Download the latest released `url-shortener-1.0.0.zip` archive found here: https://github.com/alexd-ev/url-shortener/releases/latest. Create an environment with an application name. Select Docker as the platform, then select local file as the application code. Finally, upload the downloaded zip.

Go to environment domain public URL.

If the ECR image was to be used rather than building the [`Dockerfile`](../Dockerfile) in the instance, add this image configuration to [`Dockerrun.aws.json`](../Dockerrun.aws.json) after line 2, then just zip [`.ebextensions/`](../.ebextensions) + [`Dockerrun.aws.json`](../Dockerrun.aws.json) and upload to Elastic Beanstalk:
```json
"Image": {
    "Name": "YOUR_AWS_ACCOUNT_ID.dkr.ecr.YOUR_REGION.amazonaws.com/YOUR_REPOSITORY_NAME",
    "Update": "true"
}
```

# Author
`alexd-ev` (Alex Davidson)

Copyright Alex Davidson (c) 2026
