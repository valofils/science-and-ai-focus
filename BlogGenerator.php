<?php
class BlogGenerator {
    private string $apiKey;
    private string $cacheDir;
    private string $model = "claude-sonnet-4-20250514";

    public function __construct(string $apiKey, string $cacheDir = "/tmp/blog_cache") {
        $this->apiKey   = $apiKey;
        $this->cacheDir = $cacheDir;
        if (!is_dir($cacheDir)) mkdir($cacheDir, 0700, true);
    }

    public function generate(string $topic, string $tone = "curious and accessible",
                             string $audience = "educated non-specialist"): array {
        $cacheKey  = md5($topic . $tone . $audience);
        $cachePath = "{$this->cacheDir}/{$cacheKey}.json";

        if (file_exists($cachePath)) {
            return json_decode(file_get_contents($cachePath), true);
        }

        $systemPrompt = "You are a science and philosophy blogger. Write engaging, accurate posts.";
        $userPrompt   = <<<PROMPT
Write a blog post about: {$topic}
Audience: {$audience}
Tone: {$tone}

Return ONLY valid JSON in this structure:
{
  "title": "...",
  "intro": "...",
  "body": ["paragraph 1", "paragraph 2", "paragraph 3"],
  "conclusion": "...",
  "tags": ["tag1", "tag2"]
}
PROMPT;

        $payload = json_encode([
            "model"      => $this->model,
            "max_tokens" => 1024,
            "system"     => $systemPrompt,
            "messages"   => [["role" => "user", "content" => $userPrompt]]
        ]);

        $ch = curl_init("https://api.anthropic.com/v1/messages");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_HTTPHEADER     => [
                "x-api-key: {$this->apiKey}",
                "anthropic-version: 2023-06-01",
                "content-type: application/json",
            ],
        ]);
        $raw = curl_exec($ch);
        curl_close($ch);

        $resp    = json_decode($raw, true);
        $content = $resp["content"][0]["text"] ?? "{}";
        $post    = json_decode($content, true) ?? [];

        file_put_contents($cachePath, json_encode($post));
        return $post;
    }
}

// usage
$gen  = new BlogGenerator($_ENV["ANTHROPIC_API_KEY"]);
$post = $gen->generate(
    topic: "The role of entropy in biological evolution",
    tone:  "philosophical and engaging"
);
echo $post["title"] . "\n";
foreach ($post["body"] as $para) echo $para . "\n\n";
