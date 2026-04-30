import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                "resources/js/modules/navigation.ts",
                "resources/js/modules/preview/preview.ts",
                "resources/css/modules/navigation.scss",
                "resources/css/app/table-of-content.scss",
            ],
            refresh: true,
        }),
    ],
    build: {
        minify: "terser",
        write: true,
        outDir: "./public/build",
        cssCodeSplit: true,
        cssMinify: true,
        rollupOptions: {
            output: {
                entryFileNames: `assets/[name].js`,
                chunkFileNames: `assets/[name].js`,
                assetFileNames: `assets/[name].[ext]`,
                generatedCode: {
                    sourcemap: true,
                    arrowFunctions: true,
                    constBindings: true,
                    objectShorthand: true,
                    preset: "es2015",
                    reservedNamesAsProps: true,
                    symbols: true,
                },
                minifyInternalExports: true,
                esModule: true,
                format: "es",
                noConflict: true,
                strict: true,
            },
        },
    },
});
