<?php

namespace Patrimeo\Contracts;

use Patrimeo\Contracts\Enums\Capability;

interface AddonDescriptor
{
    public function getKey(): string;
    public function getCapability(): Capability;
    public function getLabel(): string;
    public function getServiceClass(): string;
    public function getVersion(): string;
    public function getDefaultSettings(): array;
}
