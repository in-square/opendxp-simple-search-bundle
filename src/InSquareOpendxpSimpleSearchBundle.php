<?php

namespace InSquare\OpendxpSimpleSearchBundle;

use InSquare\OpendxpSimpleSearchBundle\DependencyInjection\Compiler\RegisterExtractorsPass;
use InSquare\OpendxpSimpleSearchBundle\DependencyInjection\InSquareOpendxpSimpleSearchExtension;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\ExtensionInterface;
use Symfony\Component\HttpKernel\Bundle\Bundle;

final class InSquareOpendxpSimpleSearchBundle extends Bundle
{
    public function build(ContainerBuilder $container): void
    {
        parent::build($container);

        $container->addCompilerPass(new RegisterExtractorsPass());
    }

    public function getContainerExtension(): ?ExtensionInterface
    {
        if ($this->extension === null) {
            $this->extension = new InSquareOpendxpSimpleSearchExtension();
        }

        return $this->extension;
    }

    public function getPath(): string
    {
        return \dirname(__DIR__);
    }
}
