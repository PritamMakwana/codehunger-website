const ytdl = require('@distube/ytdl-core');
const getVideoDetails = async (url) => {
    try {
        const info = await ytdl.getInfo(url);
        const details = {
            title: info.videoDetails.title,
            description: info.videoDetails.description,
            thumbnails: info.videoDetails.thumbnails,
            keywords: info.videoDetails.keywords,
        };

        console.log(JSON.stringify(details));
    } catch (error) {
        console.error(`Error: ${error.message}`);
        process.exit(1);
    }
};

const url = process.argv[2];

if (!url) {
    console.error('Usage: node getVideoDetails.js <URL>');
    process.exit(1);
}

getVideoDetails(url);
