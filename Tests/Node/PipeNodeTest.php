<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\Component\ExpressionLanguage\Tests\Node;

use Symfony\Component\ExpressionLanguage\Node\BinaryNode;
use Symfony\Component\ExpressionLanguage\Node\ConstantNode;
use Symfony\Component\ExpressionLanguage\Node\PipeNode;
use Symfony\Component\ExpressionLanguage\Node\PipeValueNode;

class PipeNodeTest extends AbstractNodeTestCase
{
    public static function getEvaluateData(): array
    {
        // "a" ~ "b" |> $$ ~ "c" => "abc"
        $concatPipe = new PipeNode(
            new BinaryNode('~', new ConstantNode('a'), new ConstantNode('b')),
            new BinaryNode('~', new PipeValueNode(), new ConstantNode('c')),
        );

        // max(1,2,3) |> min($$,4,5,6) — tested via evaluate with functions

        // 1 |> $$ + 1 |> $$ * 2 => 4
        $chainedPipe = new PipeNode(
            new PipeNode(
                new ConstantNode(1),
                new BinaryNode('+', new PipeValueNode(), new ConstantNode(1)),
            ),
            new BinaryNode('*', new PipeValueNode(), new ConstantNode(2)),
        );

        return [
            ['abc', $concatPipe],
            [4, $chainedPipe],
        ];
    }

    public static function getCompileData(): array
    {
        // "a" ~ "b" |> $$ ~ "c"
        $concatPipe = new PipeNode(
            new BinaryNode('~', new ConstantNode('a'), new ConstantNode('b')),
            new BinaryNode('~', new PipeValueNode(), new ConstantNode('c')),
        );

        // 1 |> $$ + 1 |> $$ * 2
        $chainedPipe = new PipeNode(
            new PipeNode(
                new ConstantNode(1),
                new BinaryNode('+', new PipeValueNode(), new ConstantNode(1)),
            ),
            new BinaryNode('*', new PipeValueNode(), new ConstantNode(2)),
        );

        return [
            ['(static function ($__pipe) { return ($__pipe . "c"); })(("a" . "b"))', $concatPipe],
            ['(static function ($__pipe) { return ($__pipe * 2); })((static function ($__pipe) { return ($__pipe + 1); })(1))', $chainedPipe],
        ];
    }

    public static function getDumpData(): array
    {
        $concatPipe = new PipeNode(
            new BinaryNode('~', new ConstantNode('a'), new ConstantNode('b')),
            new BinaryNode('~', new PipeValueNode(), new ConstantNode('c')),
        );

        return [
            ['(("a" ~ "b") |> ($$ ~ "c"))', $concatPipe],
        ];
    }
}
