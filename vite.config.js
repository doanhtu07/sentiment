import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'

export default defineConfig({
  plugins: [
    laravel({
      input: [
        'resources/scss/app.scss',
        'resources/js/app.js',

        'resources/js/vendors/axios.js',
      ],
      refresh: true,
    }),
  ],
  server: {
    hmr: {
      host: 'localhost',
      protocol: 'ws',
    },
  },
  css: {
    preprocessorOptions: {
      scss: {
        // quietDeps: true,
        silenceDeprecations: [
          'import',
          'color-functions',
          'global-builtin',
        ],
      },
    },
  },
})
