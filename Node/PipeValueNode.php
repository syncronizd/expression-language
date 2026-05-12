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
 * Represents the "$$" pipe value placeholder, referring to the result of the
 * left-hand side of the enclosing pipe operator.
 *
 * @internal
 */
class PipeValueNode extends Node
{
    public function compile(Compiler $compiler): void
    {
        $compiler->raw('$__pipe');
    }

    public function evaluate(array $functions, array $values): mixed
    {
        return $values['$$'];
    }

    public function toArray(): array
    {
        return ['$$'];
    }
}
