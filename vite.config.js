import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/Site/site.state.loggedout-1.0.0.css',
                'resources/css/Site/site.state.loggedout.theme.darkgreen-1.0.0.css',

                'resources/js/app.js'],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});

// export default defineConfig({
//     plugins: [
//         laravel({
//             input: [
//                 'resources/css/app.css',
//                 'resources/css/Site/site-1.0.0.css',
//                 'resources/css/Site/site.theme.light-1.0.0.css',
                
//                 'resources/js/app.js',
//             ],
//             refresh: true,
//         }),
//         bunny({
//             fonts: {
//                 'Instrument Sans': [400, 500, 600],
//             },
//         }),
//     ],
// });
