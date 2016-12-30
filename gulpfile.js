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

elixir(function (mix) {

    mix.sass('app.scss')
        .webpack('app.js')
        .copy('packages/czone/ticket/src/public/images', 'public/images/ticket')
        .copy('packages/czone/ticket/src/public/admin/images', 'public/admin/images/ticket')
        .copy('packages/czone/users/src/public/admin/images', 'public/admin/images/users')


        //---------- migrations ---------------------------
      //  .copy('packages/czone/ticket/src/migrations', 'database/migrations')

});



elixir.config.assetsPath = 'resources/assets/admin';

elixir(function (mix) {

    mix.sass('app.scss','public/admin/css/app.css');
    mix.webpack('app.js','public/admin/js/app.js');
});
