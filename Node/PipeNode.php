<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\Component\ExpressionLanguage\Node;

use Symfony\Component\ExpressionLanguage\Compiler;

/**
 * Represents the forward pipe operator (|>), passing the left-hand result to
 * the right-hand expression as "$$".
 *
 * @internal
 */
class PipeNode extends Node
{
    public function __construct(Node $left, Node $right)
    {
        parent::__construct(['left' => $left, 'right' => $right]);
    }

    public function compile(Compiler $compiler): void
    {
        $compiler
            ->raw('(fn ($__pipe) => ')
            ->compile($this->nodes['right'])
            ->raw(')(')
            ->compile($this->nodes['left'])
            ->raw(')')
        ;
    }

    public function evaluate(array $functions, array $values): mixed
    {
        $values['$$'] = $this->nodes['left']->evaluate($functions, $values);

        return $this->nodes['right']->evaluate($functions, $values);
    }

    public function toArray(): array
    {
        return ['(', $this->nodes['left'], ' |> ', $this->nodes['right'], ')'];
    }
}
