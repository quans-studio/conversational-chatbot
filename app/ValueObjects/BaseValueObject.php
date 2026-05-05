<?php

namespace App\ValueObjects;

use Illuminate\Contracts\Database\Eloquent\Castable;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Contracts\Database\Eloquent\CastsInboundAttributes;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Contracts\Support\Jsonable;
use JsonException;
use JsonSerializable;
use Stringable;

abstract class BaseValueObject implements Arrayable, Castable, Jsonable, JsonSerializable, Stringable
{
    /**
     * @throws JsonException
     */
    public function __toString(): string
    {
        return $this->toJson();
    }

    /**
     * @throws JsonException
     */
    public function toJson($options = 0): string
    {
        return json_encode($this->toArray(), JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | $options);
    }

    /**
     * @throws JsonException
     */
    public function jsonSerialize(): string
    {
        return $this->toJson();
    }

    abstract public static function castUsing(array $arguments): string|CastsAttributes|CastsInboundAttributes;

    abstract public static function fromArray(array $data): self;

    abstract public function toArray(): array;
}
