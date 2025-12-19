<?php return array(
    'root' => array(
        'name' => 'yourname/pizza-app',
        'pretty_version' => '1.0.0+no-version-set',
        'version' => '1.0.0.0',
        'reference' => null,
        'type' => 'project',
        'install_path' => __DIR__ . '/../../',
        'aliases' => array(),
        'dev' => true,
    ),
    'versions' => array(
        'yourname/pizza-app' => array(
            'pretty_version' => '1.0.0+no-version-set',
            'version' => '1.0.0.0',
            'reference' => null,
            'type' => 'project',
            'install_path' => __DIR__ . '/../../',
            'aliases' => array(),
            'dev_requirement' => false,
        ),
        'yourname/pizza-library' => array(
            'pretty_version' => 'dev-main',
            'version' => 'dev-main',
            'reference' => '8007427d95f45f8432725231719b10713b2f68f4',
            'type' => 'library',
            'install_path' => __DIR__ . '/../yourname/pizza-library',
            'aliases' => array(
                0 => '9999999-dev',
            ),
            'dev_requirement' => false,
        ),
    ),
);
