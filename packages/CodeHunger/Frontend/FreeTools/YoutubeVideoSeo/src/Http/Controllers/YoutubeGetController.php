<?php

namespace CodeHunger\Frontend\FreeTools\YoutubeVideoSeo\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use YoutubeDl\Options;
use YoutubeDl\YoutubeDl;

class YoutubeGetController extends Controller
{
    use SEOToolsTrait;
    /**
     * Display the YouTube Audio Download page.
     *
     * @return \Illuminate\View\View
     * @method GET /free/get-youtube-video-seo
     */
    public function getYoutubeVideoSeoPage()
    {
        $this->seo()->setTitle('Optimize Your YouTube Videos: Free YouTube Video SEO Tool');
        $this->seo()->setCanonical(url('/free/get-youtube-video-seo'));
        SEOMeta::addKeyword([
            'YouTube video SEO',
            'Free YouTube SEO tool',
            'Optimize YouTube videos',
            'Improve YouTube rankings',
            'YouTube keyword optimization',
            'Boost YouTube video visibility',
            'YouTube SEO tips',
            'Optimize video titles and tags',
            'YouTube video optimization tool',
            'YouTube description optimizer',
        ]);
        $this->seo()->setDescription('Optimize your YouTube videos effortlessly with our free SEO tool. Get actionable insights to enhance titles, tags, and descriptions, improving your video rankings and reaching a larger audience. Perfect for creators aiming to maximize their content\'s visibility.');
        return view('youtubevideoseo::youtube-seo.index');
    }

    /**
     * Handle the form submission for YouTube audio download.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\View\View
     * @method GET /free/youtube-seo-download-details
     */
    public function youtubeSeoDownloadDetails(Request $request)
    {
        $url = $request->input('url');

        $this->seo()->setTitle('Optimize Your YouTube Videos: Free YouTube Video SEO Tool');
        $this->seo()->setCanonical(url('/free/youtube-seo-download-details/?url=' . $url));
        SEOMeta::addKeyword([
            'YouTube video SEO',
            'Free YouTube SEO tool',
            'Optimize YouTube videos',
            'Improve YouTube rankings',
            'YouTube keyword optimization',
            'Boost YouTube video visibility',
            'YouTube SEO tips',
            'Optimize video titles and tags',
            'YouTube video optimization tool',
            'YouTube description optimizer',
        ]);
        $this->seo()->setDescription('Optimize your YouTube videos effortlessly with our free SEO tool. Get actionable insights to enhance titles, tags, and descriptions, improving your video rankings and reaching a larger audience. Perfect for creators aiming to maximize their content\'s visibility.');

        $request->validate([
            'url' => ['required', 'url'],
        ], [
            'url.required' => 'The YouTube video URL is required.',
            'url.url' => 'The YouTube video URL must be a valid URL.',
        ]);



        $escapedUrl = escapeshellarg($url);
        $metadata = $this->getVideoDetails($escapedUrl);

        if (!$metadata) {
            return redirect()->back()->with('error', 'Failed to retrieve video details. Please try again.');
        }

        return view('youtubevideoseo::youtube-seo.details', [
            'metadata' => $metadata,
            'url' => $url,
        ]);
    }

    /**
     * Download the audio from the specified YouTube video.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse|\Illuminate\Http\RedirectResponse
     * @method POST /free/youtube-audio-download-save
     */
    public function youtubeAudioDownloadSave(Request $request)
    {
        $url = $request->input('url');
        $quality = $request->input('quality', 'highestaudio');

        $title = $request->input('title') ?? 'music';
        $fileName = Str::slug($title) . '.mp3';
        $outputPath = $fileName;

        $downloadPath = storage_path('app/public/yt/' . $outputPath);

        $escapedUrl = escapeshellarg($url);
        $escapedOutputPath = escapeshellarg($downloadPath);
        $escapedQuality = escapeshellarg($quality);

        exec("node node/downloadAudio.js $escapedUrl $escapedOutputPath $escapedQuality");

        if (file_exists($downloadPath)) {
            return response()->download($downloadPath, $fileName)->deleteFileAfterSend(true);
        } else {
            return redirect()->back()->with('error', 'Failed to download the audio. Please try again.');
        }
    }

    /**
     * Retrieve video details from YouTube using a Node.js script.
     *
     * @param  string  $url
     * @return array|null
     */
    private function getVideoDetails($url)
    {
        $command = "node node/getVideoDetails.js $url";

        // $yt = new YoutubeDl();
        // $yt->setBinPath('C:/xampp/htdocs/yt-dlp.exe');
        // $collection = $yt->download(
        //     Options::create()
        //         ->downloadPath('pubsdflic')
        //         ->url('https://www.youtube.com/watch?v=oDAw7vW7H0c')
        // );
        // dd($collection);
        $output = shell_exec($command);

        return json_decode($output, true);
    }

    /**
     * Handle the download of a thumbnail image.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     * @url /free/youtube-download-thumbnail
     * @method GET
     */
    public function youtubeDownloadThumbnail(Request $request)
    {
        $url = $request->query('url');
        $title = $request->query('title');
        $width = $request->query('width');
        $height = $request->query('height');

        if (filter_var($url, FILTER_VALIDATE_URL) === false) {
            return response('Invalid URL', 400);
        }

        $fileName = $this->generateFileName($title, $width, $height);

        try {
            $response = Http::get($url);

            if ($response->successful()) {
                $contentType = $response->header('Content-Type') ?? 'image/jpeg';

                return response($response->body(), 200, [
                    'Content-Type' => $contentType,
                    'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
                ]);
            } else {
                return response('Error fetching the image from the source', 500);
            }
        } catch (\Exception $e) {
            return response('An error occurred: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Generate a filename for the image based on title, width, and height.
     *
     * @param string $title
     * @param int $width
     * @param int $height
     * @return string
     */
    private function generateFileName($title, $width, $height)
    {
        $safeTitle = Str::slug($title, '-');
        return "{$safeTitle}-{$width}x{$height}.jpg";
    }
}
