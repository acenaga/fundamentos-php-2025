<?php

namespace App;

class Course
{
    public function __construct(
        public string $title,
        public string $subtitle,
        public string $description,
        public array $tags,
        public CourseType $type = CourseType::FREE
    ) {}

    public function addTag(string $tag): void
    {
        if(in_array($tag, $this->tags)) {
            return; // No agregar si ya existe
        }
        if(empty($tag)) {
            return; // No agregar si la etiqueta está vacía
        }
        if (count($this->tags) >= 5) {
            return; // No agregar si ya hay 5 etiquetas
            // Alternatively, you could throw an exception:
            //throw new \Exception('No se pueden agregar más de 5 etiquetas.');
        }
        $this->tags[] = $tag;
    }

    public function __get(string $name)
    {
        if (property_exists($this, $name)) {
            return $this->$name;
        }
        throw new \Exception("Property {$name} does not exist.");
    }

    public function __toString(): string
    {
        $html = "<h1>{$this->title} {$this->type->label()}</h1>";
        $html .= "<h2>{$this->subtitle}</h2>";
        $html .= "<p>{$this->description}</p>";
        $html .= "<ul>";
        foreach ($this->tags as $tag) {
            $html .= "<li>{$tag}</li>";
        }
        $html .= "</ul>";
        return $html;
    }
}