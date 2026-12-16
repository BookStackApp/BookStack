<?php

namespace BookStack\Uploads;

class DataUri
{
    protected string $mimeType = '';
    protected array $parameters = [];
    protected string $data = '';

    public function __construct(
        protected string $uri
    ) {
        $this->parse();
    }

    /**
     * Get the parsed main defined type, without any parameters.
     * Will always be lower-case.
     */
    public function getMainType(): string
    {
        return $this->mimeType;
    }

    /**
     * Get the parameters of this data URI.
     * These are parts of the type within the URI such as 'charset=US-ASCII'.
     * This returns an array of these parameters as strings in that same format.
     * @return string[]
     */
    public function getParameters(): array
    {
        return $this->parameters;
    }

    /**
     * Get the actual decoded data content from this data uri.
     */
    public function getData(): string
    {
        return $this->data;
    }

    /**
     * Ensure this data URI parsed correctly and has a type and data set.
     */
    public function isValidAndNonEmpty(): bool
    {
        return !empty($this->mimeType) && !empty($this->data);
    }

    /**
     * Parse a data URI into its components.
     */
    protected function parse(): void
    {
        $uri = trim($this->uri);
        $dataLen = strlen('data:');
        if (strtolower(substr($uri, 0, $dataLen)) === 'data:') {
            $uri = substr($uri, $dataLen);
        }

        $typeAndData = explode(',', $uri, 2);
        if (count($typeAndData) != 2) {
            return;
        }

        [$type, $encodedData] = $typeAndData;
        if ($type === '') {
            $type = 'text/plain;charset=US-ASCII';
        }

        $typeParts = explode(';', $type);
        if (strtolower(trim(end($typeParts))) === 'base64') {
            $this->data = base64_decode($encodedData, true) ?: '';
            array_pop($typeParts);
        } else {
            $this->data = urldecode($encodedData);
        }

        $this->mimeType = strtolower(trim(array_shift($typeParts)));

        foreach ($typeParts as $part) {
            $paramParts = explode('=', $part, 2);
            if (count($paramParts) < 2) {
                continue;
            }
            $this->parameters[] = trim($paramParts[0]) . '=' . trim($paramParts[1]);
        }
    }
}
