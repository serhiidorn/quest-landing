import { defineConfig } from 'vitest/config'

// PHP renders the page; Vite only bundles styles and scripts and leaves a manifest with their hashed names.
export default defineConfig({
  base: '/build/',
  publicDir: false,
  build: {
    outDir: 'public/build',
    manifest: 'manifest.json',
    assetsInlineLimit: 0,
    rollupOptions: { input: 'frontend/main.ts' },
  },
  test: { include: ['tests/js/**/*.test.ts'] },
})
