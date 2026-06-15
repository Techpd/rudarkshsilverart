import { defineConfig } from 'vite';
import { resolve }      from 'path';
import { viteStaticCopy } from 'vite-plugin-static-copy';

export default defineConfig( {
  root: resolve( __dirname, 'assets/src' ),

  build: {
    outDir:       resolve( __dirname, 'assets/dist' ),
    emptyOutDir:  true,
    manifest:     true,
    minify:       'esbuild',
    target:       'es2020',
    cssCodeSplit: true,
    assetsInlineLimit: 0,

    rollupOptions: {
      input: {
        main:   resolve( __dirname, 'assets/src/js/main.js' ),
        blocks: resolve( __dirname, 'assets/src/js/blocks.js' ),
        editor: resolve( __dirname, 'assets/src/scss/editor.scss' ),
      },
      output: {
        entryFileNames: 'js/[name].[hash].js',
        chunkFileNames: 'js/[name].[hash].js',
        assetFileNames: ( assetInfo ) => {
          if ( /\.(css)$/i.test( assetInfo.name ) ) return 'css/[name].[hash][extname]';
          if ( /\.(png|jpe?g|svg|gif|webp|avif|ico)$/i.test( assetInfo.name ) ) return 'images/[name].[hash][extname]';
          if ( /\.(woff2?|ttf|eot)$/i.test( assetInfo.name ) ) return 'fonts/[name].[hash][extname]';
          return 'assets/[name].[hash][extname]';
        },
      },
    },
  },

  css: {
    preprocessorOptions: {
      scss: {
        // Auto-prepend design tokens to every SCSS partial (not main.scss itself)
        // Use loadPaths so Bootstrap SCSS can resolve its own imports
        loadPaths: [ resolve( __dirname, 'node_modules' ) ],
      },
    },
  },

  resolve: {
    alias: {
      '~bootstrap': resolve( __dirname, 'node_modules/bootstrap' ),
    },
  },

  plugins: [
    viteStaticCopy( {
      targets: [
        { src: resolve( __dirname, 'assets/src/images/**' ), dest: 'images' },
        { src: resolve( __dirname, 'assets/src/css/theme-overrides.css' ), dest: 'css' },
      ],
    } ),
  ],
} );
