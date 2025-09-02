import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 
                'resources/js/app.js',
                'resources/css/home.css',
                'resources/js/app.js',
                'resources/css/pesquisa.css',
                'resources/js/pesquisa.js',
                'resources/js/adicionar.js',
                'resources/js/funcao.js',
                'resources/js/login.js',
                'resources/js/cadastro.js',
                'resources/js/redefinir.js',
                'resources/js/verificar.js',
                'resources/css/cadastro.css',
                'resources/css/pi.css',
                'resources/Img/*.png',
                'resources/Img/home_carrossel/*.png',
                'resources/Img/home_carrossel/*.jpg',],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
