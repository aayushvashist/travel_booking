const mix = require('laravel-mix');

mix.styles(
    [
        'resources/css/app.css',
        'resources/css/travel.css'
    ],
    'public/css/user.css'
);

mix.scripts(
    [
        'resources/js/app.js',
        'resources/js/main.js'
    ],
    'public/js/user.js'
);

// Admin LTE assets
mix.styles(
    [
        'node_modules/admin-lte/dist/css/adminlte.min.css'
    ],
    'public/css/admin.css'
);

mix.scripts(
    [
        'node_modules/admin-lte/dist/js/adminlte.min.js'
    ],
    'public/js/admin.js'
);

mix.version();
