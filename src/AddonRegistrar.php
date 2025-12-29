<?php

namespace Patrimeo\Contracts;


use Patrimeo\Contracts\AddonDescriptor;

interface AddonRegistrar
{
    public function register(AddonDescriptor $addon);
}
