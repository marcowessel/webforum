<?php

namespace App\Enums;

/**
 * Semantic icon identifiers stored on `categories.icon` for discussion tables ("Plaudertische").
 *
 * Keeps SVG markup decoupled in the `<x-table-icon>` Blade component while ensuring
 * persisted icon keys are statically typed across models, factories, and seeders.
 */
enum CategoryIcon: string
{
    case Coffee = 'coffee';
    case Chest = 'chest';
    case Garden = 'garden';
    case Pot = 'pot';
    case Lamp = 'lamp';
    case Book = 'book';
    case Radio = 'radio';
    case Paw = 'paw';
    case Bench = 'bench';
    case Teapot = 'teapot';
    case Yarn = 'yarn';
    case Dialogue = 'dialogue';
}
