<?php

namespace Webites\Infakt\Request;

interface RequestInterface
{
    public function prepare();

    public function handle();
}
