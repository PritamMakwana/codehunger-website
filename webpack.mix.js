const mix = require('laravel-mix');
const NodePolyfillPlugin = require("node-polyfill-webpack-plugin");
const webpack = require('webpack');

mix.webpackConfig({
    plugins: [
        new NodePolyfillPlugin(),
        new webpack.IgnorePlugin({
            resourceRegExp: /^http2$/,  // Ignore http2 module
        })
    ],
    resolve: {
        extensions: ['.wasm', '.mjs', '.js', '.jsx', '.json', '.*'],
        fallback: {
            "fs": false,  // Set to false as fs is not needed in the browser
            "path": require.resolve("path-browserify"),
            "crypto": require.resolve("crypto-browserify"),
            "stream": require.resolve("stream-browserify"),
            "util": require.resolve("util/"),
            "buffer": require.resolve("buffer/"),
        }
    }
});

mix.js('resources/js/app.js', 'public/js');
