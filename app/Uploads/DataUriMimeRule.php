<?php

namespace BookStack\Uploads;

use BookStack\Util\WebSafeMimeSniffer;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;
use InvalidArgumentException;

/**
 * A validation rule to ensure the data of a data URI is confirmed to be
 * a specific mime type. This sniffs the actual data content, instead of
 * relying on the mime/type specified in the data URI itself.
 */
class DataUriMimeRule implements ValidationRule
{
    public function __construct(
        protected string $requiredMime
    ) {
        if (empty($requiredMime)) {
            throw new InvalidArgumentException('A required mime type must be provided');
        }
    }

    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!is_string($value)) {
            $fail('validation.base64_uri_mime')->translate(['mime' => $this->requiredMime]);
            return;
        }

        $uri = new DataUri($value);

        if (!$uri->isValidAndNonEmpty()) {
            $fail('validation.base64_uri_mime')->translate(['mime' => $this->requiredMime]);
            return;
        }

        $sniffer = new WebSafeMimeSniffer();
        $imageData = $uri->getData();
        $mime = $sniffer->sniff($imageData);

        if ($mime !== $this->requiredMime) {
            $fail('validation.base64_uri_mime')->translate(['mime' => $this->requiredMime]);
        }
    }
}
