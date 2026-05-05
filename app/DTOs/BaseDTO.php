<?php

namespace App\DTOs;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Contracts\Support\Jsonable;
use Illuminate\Support\Str;
use JsonSerializable;
use Stringable;

abstract readonly class BaseDTO implements Arrayable, Jsonable, JsonSerializable, Stringable
{
    public function __toString(): string
    {
        return $this->toJson();
    }

    public function toArray(): array
    {
        return $this->toArrayWithSnakeKeys();
    }

    public function toJson($options = JSON_UNESCAPED_UNICODE): string
    {
        return json_encode($this->toArray(), $options);
    }

    public function jsonSerialize(): string
    {
        return $this->toJson();
    }

    protected function toArrayWithSnakeKeys(): array
    {
        $dto = [];

        foreach (get_object_vars($this) as $key => $value) {
            $dto[Str::snake($key)] = $value;
        }

        return $dto;
    }
}
