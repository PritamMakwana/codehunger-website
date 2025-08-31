const fs = require('fs');
const ytdl = require('@distube/ytdl-core');

const downloadAudio = async (url, outputPath, quality) => {
    try {
        console.log(`Starting download from ${url} with quality ${quality}`);

        const audioStream = ytdl(url, { quality });

        audioStream.pipe(fs.createWriteStream(outputPath));

        audioStream.on('end', () => {
            console.log(`Download completed and saved to ${outputPath}`);
        });

        audioStream.on('error', (error) => {
            console.error(`Error during download: ${error.message}`);
        });

    } catch (error) {
        console.error(`Error: ${error.message}`);
    }
};

const url = process.argv[2];
const outputPath = process.argv[3];
const quality = process.argv[4] || 'highestaudio';

if (!url || !outputPath) {
    console.error('Usage: node downloadAudio.js <URL> <outputPath> [quality]');
    process.exit(1);
}

downloadAudio(url, outputPath, quality);


