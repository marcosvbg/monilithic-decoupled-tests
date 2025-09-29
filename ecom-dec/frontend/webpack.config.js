const path = require('path');
const HtmlWebpackPlugin = require('html-webpack-plugin');
const CopyWebpackPlugin = require('copy-webpack-plugin');

module.exports = {
    entry: './src/index.js', // Entry point
    output: {
        path: path.resolve(__dirname, 'dist'),
        filename: 'bundle.[contenthash].js', // Cache-busting
        clean: true, // Clean old builds
        publicPath: '/' // <-- important!
    },
    module: {
        rules: [
            {
                test: /\.html$/,  // Match any HTML file
                use: ['html-loader'],
            },
            {
                test: /\.js$/, // Babel for JS
                exclude: /node_modules/,
                use: 'babel-loader',
            },
            {
                test: /\.(png|jpe?g|gif|svg|ico)$/i, // Image assets
                type: 'asset/resource',
            },
        ],
    },
    plugins: [
        new HtmlWebpackPlugin({
            template: './public/index.html'
        }),
        new CopyWebpackPlugin({
      patterns: [
        {
          from: './public/assets/templates',  // Path to the folder you want to copy (e.g., "assets")
          to: 'assets/templates',         // Path in the dist folder (this is relative to 'dist')
        },
      ],
    }),
    ],
    devServer: {
        static: './dist',
        hot: true,
        open: true,
        port: 3000,
        historyApiFallback: true
    },
    resolve: {
        extensions: ['.js'],
    },
};