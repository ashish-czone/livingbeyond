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


/*elixir(mix => {
    mix.sass('app.scss')
       .webpack('app.js');
});*/


/*
 Note:  do not break elixir calls into multiple as it will lead to breaking webpack.
 */
elixir(function (mix) {

    //=====================================
    //--- frontend section starts here ---
    //--setting up resource path for frontend section
    elixir.config.assetsPath = 'packages/czone/frontend/src/public';
    mix.sass('app.scss', 'public/frontend/css/app.css');

    mix.webpack('app.js', 'public/frontend/js/app.js');
    //
    //mix.copy('packages/czone/ticket/src/public/frontend/images', 'public/frontend/images/ticket');
    //=====================================

    //---- admin section starts here ------
    //--setting up resource path for admin section
   /* elixir.config.assetsPath = 'packages/czone/admin/src/public';

    mix.sass('app.scss','public/admin/css/app.css');
    mix.webpack('app.js','public/admin/js/app.js');

    mix.copy('packages/czone/ticket/src/public/admin/images', 'public/admin/images/ticket');
    mix.copy('packages/czone/users/src/public/admin/images', 'public/admin/images/users');*/
    //=====================================

    //---------- migrations ---------------------------
    //  .copy('packages/czone/ticket/src/migrations', 'database/migrations')

});