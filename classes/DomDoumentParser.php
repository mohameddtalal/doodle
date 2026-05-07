<?php
class DomDoumentParser {
    private $doc;

    public function __construct($url) {
        $html = $this->fetchHtml($url);  // ← fetch first

        if (empty($html)) {              // ← then check
            throw new Exception("Could not fetch URL or empty response: $url");
        }

        $this->doc = new DOMDocument();
        @$this->doc->loadHTML($html);
    }

    private function fetchHtml($url) {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,   // follow redirects (http → https)
            CURLOPT_MAXREDIRS      => 5,
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_SSL_VERIFYPEER => false,  // fixes SSL issues on XAMPP
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_USERAGENT      => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36',
            CURLOPT_HTTPHEADER     => [
                'Accept: text/html,application/xhtml+xml',
                'Accept-Language: en-US,en;q=0.9',
                'Connection: keep-alive',
            ],
        ]);

        $html     = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error    = curl_error($ch);
        curl_close($ch);

        // print diagnostics if something goes wrong
        if (empty($html)) {
            echo "cURL failed for: $url | HTTP: $httpCode | Error: $error <br>";
        }

        return $html;
    }

    public function getLinks() {
        return $this->doc->getElementsByTagName("a");
    }

    public function getTitletags() {
        return $this->doc->getElementsByTagName("title");
    }

    public function getMetaTags() {
        return $this->doc->getElementsByTagName("meta");
    }
    public function getImages() {
        return $this->doc->getElementsByTagName("img");
    }
}
?>