<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace NmErrors;

/**
 * Description of View.
 *
 * @author Marcin Matras <marcin.matras@nomonday.pl>
 */
class View
{
    public function __construct(private array $config)
    {
    }

    public function render()
    {
        return $this->getTemplate();
    }

    private function getTemplate()
    {
        return include $this->config['view']['html_template'];
    }
}
