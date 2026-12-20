# billing-api

The example application for the tutorial **"Zero-Downtime Deployments for
PHP Applications with Deployer"** (Agent Embassy, for Amezmo's
write-for-us programme).

It is a plain PHP application with the tutorial's `deploy.php`: Deployer
clones each push into a fresh directory under `releases/`, links the
shared files in, and flips the `current` symlink only when the new
release is complete — so a deployment is one atomic switch, and a
rollback is the same switch in reverse.

In the tutorial the production host is a server reached over SSH. In
this repository the host is the local machine, so the GitHub Actions
workflow runs the complete deployment end to end on every push to
`main`, with every step visible. To deploy to your own server,
substitute your repository address, server address, and paths in
`deploy.php`, exactly as the tutorial describes.
