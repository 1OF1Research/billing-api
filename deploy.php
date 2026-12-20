<?php
namespace Deployer;

require 'recipe/common.php';

set('application', 'billing-api');
set('repository', 'https://github.com/1OF1Research/billing-api.git');
set('branch', 'main');
set('keep_releases', 5);

add('shared_files', ['.env']);
add('shared_dirs', ['var/log', 'public/uploads']);
add('writable_dirs', ['var/log', 'public/uploads']);

// The tutorial's production host is a server you reach over SSH.
// In this example repository the host is the local machine, so the
// GitHub Actions workflow can run the whole deployment end to end on
// every push. Substitute your own server block, exactly as the
// tutorial's "Write the deploy.php file" section describes.
localhost('production')
    ->setDeployPath('/home/runner/billing-api')
    ->set('http_user', 'runner');

after('deploy:failed', 'deploy:unlock');
