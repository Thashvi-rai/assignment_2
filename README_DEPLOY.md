Deploying this PHP app to Render (Docker)

This repository contains a simple PHP application (index.php) and supporting assets.
Below are step-by-step instructions to push the project to GitHub and deploy it on Render using the provided Dockerfile.

1) Prepare a GitHub repository
- Create a new repository on GitHub (private or public).
- From your project folder (Windows cmd.exe), run:

  git init
  git add .
  git commit -m "Initial commit for assignment_2"
  git branch -M main
  git remote add origin https://github.com/YOUR_USERNAME/YOUR_REPO.git
  git push -u origin main

Replace the remote URL with the repo you created.

2) Files included for deployment
- `Dockerfile` — builds an Apache+PHP container and copies the app into `/var/www/html`.
- `.dockerignore` — avoids sending large/unnecessary files to the Docker context.

3) Deploy on Render (Docker)
- Sign in to Render (https://render.com) and connect your GitHub account.
- Click New -> Web Service.
  - Connect the repo you pushed above.
  - Branch: `main` (or the branch you pushed)
  - Environment: `Docker` (Render will detect the Dockerfile in repo root)
  - Plan: Free or Paid (choose for your needs)
- Click Create Web Service. Render will build the Docker image and deploy it.
- After the build succeeds, Render provides an HTTPS URL for your app.

Notes and troubleshooting
- If Render can't find the Dockerfile, ensure it's at the repository root and committed.
- The default Apache document root in the image is `/var/www/html` — our Dockerfile copies the files there.
- If your app needs extra PHP extensions, they must be installed in the Dockerfile (not included by default).
- To redeploy after changes: commit and push to the repo branch; Render will automatically trigger a new deploy.

Optional: small test locally with Docker
- If you have Docker Desktop installed, you can test locally:

  docker build -t assignment_2:local .
  docker run -p 8080:80 assignment_2:local

- Then open http://localhost:8080 to verify the app.

If you want, I can:
- Create a small `.github/workflows` file to automatically build & push the Docker image to a registry.
- Add instructions for environment variables / secrets if your app needs them.
