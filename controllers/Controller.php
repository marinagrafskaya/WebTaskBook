<?php

abstract class Controller
{
    protected array $layout;
    protected string $title;
    protected array $view;
    protected array $data = [];

    abstract protected function index();

    public function render()
    {
        $this->index();
        $this->renderLayout();
    }

    protected function renderLayout()
    {
        extract($this->data);
        return require_once implode(DIRECTORY_SEPARATOR, array_merge([
            $_SERVER['DOCUMENT_ROOT'],
            "layouts"
        ], $this->layout));
    }

    protected function setData(array $data)
    {
        $this->data = $data;
    }

    protected function setLayout(array $layout): void
    {
        $this->layout = $layout;
    }

    protected function setTitle(string $title): void
    {
        $this->title = $title;
    }

    protected function setView(array $view): void
    {
        $this->view = $view;
    }

}
