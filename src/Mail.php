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
class Mail
{
    public function __construct(private array $config, private array $error)
    {
        $this->url = (isset($_SERVER['HTTPS']) && 'on' === $_SERVER['HTTPS'] ? 'https' : 'http')."://{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
    }

    public function send()
    {
        mail((string) $this->getEmail(), (string) $this->getSubject(), (string) $this->getContent(), $this->getHeaders());
    }

    private function getEmail()
    {
        return $this->config['report']['email'];
    }

    private function getSubject()
    {
        return vsprintf($this->config['report']['subject'], [$_SERVER['HTTP_HOST'], $this->error['type']]);
    }

    private function getContent()
    {
        return vsprintf($this->getTemplate(), [$this->url, print_r($this->error, 1)]);
    }

    private function getTemplate()
    {
        return file_get_contents($this->config['view']['mail_template']);
    }

    private function getHeaders()
    {
        $headers = 'MIME-Version: 1.0'."\r\n";

        return $headers.('Content-type:text/html;charset=UTF-8'."\r\n");
    }
}
