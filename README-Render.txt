1. Extract this add-on next to the original index.php and composer.json.
2. Commit Dockerfile and .dockerignore to the GitHub repository with your app.
3. In Render, choose New > Web Service, connect the repo and choose Docker.
4. Leave Root Directory blank if the app files are at the repo root.
   If they are inside a subfolder, set Root Directory to that folder.
5. Deploy and open the onrender.com URL.

The Docker build installs PHP mbstring and Composer dependencies, including
PHPMailer. The submitted archive has blank SMTP host and credentials and
example recipient addresses. The existing email handler needs valid settings.
Render Free blocks outbound SMTP on port 587. A paid Render Web Service can
reach port 587. Keep credentials private and outside public Git repositories.
