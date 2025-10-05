<?php

namespace App\Routing;

class Response
{

    private int $statusCode = 200;

    private array $headers = ['Content-Type' => 'application/json'];

    public function setStatus(int $code): self
    {
        $this->statusCode = $code;
        return $this;
    }

    public function setHeader(string $key, string $value): self
    {
        $this->headers[$key] = $value;
        return $this;
    }

    public function json(array $data): void
    {
        $this->applyHeaders();
        http_response_code($this->statusCode);
        echo json_encode($data);
    }

    public function text(string $content): void
    {
        $this->setHeader('Content-Type', 'text/plain');
        $this->applyHeaders();
        http_response_code($this->statusCode);
        echo $content;
    }

    private function applyHeaders(): void
    {
        foreach ($this->headers as $key => $value) {
            header("{$key}: {$value}");
        }
    }

}