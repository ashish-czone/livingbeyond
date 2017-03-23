//-- disable annoying notification popup during gulp execution
process.env.DISABLE_NOTIFIER = true;

const elixir = require('laravel-elixir');
require('laravel-elixir-vue-2');

/*
 |--------------------------------------------------------------------------
 | Elixir Asset Management
 |--------------------------------------------------------------------------
 |
 | Elixir provides a clean, fluent API for defining some basic Gulp tasks
 | for your Laravel application. By default, we are compiling the Sass
 | file for our application, as well as publishing vendor resources.
 |
 */


/*
 Note: elixir should be called only once. Multiple call doesn't work properly
 */
elixir(function (mix) {

    //======= frontend section starts here

    //--setting up resource path for frontend section
    elixir.config.assetsPath = 'resources/frontend/default/assets/theme';
    mix.sass('app.scss', '../public_html/frontend/css/app.css');

    mix.webpack('app.js', '../public_html/frontend/js/app.js');

    //
    //mix.copy('packages/czone/ticket/src/public/frontend/images', 'public/frontend/images/ticket');
    //=====================================

    //---- admin section starts here ------
    //--setting up resource path for admin section
    elixir.config.assetsPath = 'resources/admin/default/assets/theme';
    mix.sass('app.scss','../public_html/admin/css/app.css');
    mix.webpack('app.js','../public_html/admin/js/app.js');

    //mix.copy('packages/czone/ticket/src/public/admin/images', 'public/admin/images/ticket');
    //mix.copy('packages/czone/users/src/public/admin/images', 'public/admin/images/users');
    //=====================================

    //---------- migrations ---------------------------
    //  .copy('packages/czone/ticket/src/migrations', 'database/migrations')

});