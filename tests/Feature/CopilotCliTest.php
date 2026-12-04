<?php

declare(strict_types=1);

use Laravel\Boost\Install\Detection\DetectionStrategyFactory;
use Laravel\Boost\Install\Enums\McpInstallationStrategy;
use Laravel\Boost\Install\Enums\Platform;
use Revolution\Laravel\Boost\CopilotCli;

test('CopilotCli returns correct name', function (): void {
    $strategyFactory = Mockery::mock(DetectionStrategyFactory::class);
    $copilotCli = new CopilotCli($strategyFactory);

    expect($copilotCli->name())->toBe('copilot-cli');
});

test('CopilotCli returns correct display name', function (): void {
    $strategyFactory = Mockery::mock(DetectionStrategyFactory::class);
    $copilotCli = new CopilotCli($strategyFactory);

    expect($copilotCli->displayName())->toBe('GitHub Copilot CLI');
});

test('CopilotCli returns correct MCP config path', function (): void {
    $strategyFactory = Mockery::mock(DetectionStrategyFactory::class);
    $copilotCli = new CopilotCli($strategyFactory);

    expect($copilotCli->mcpConfigPath())->toBe('.github/mcp.json');
});

test('CopilotCli system detection config uses "command -v" command', function (): void {
    $strategyFactory = Mockery::mock(DetectionStrategyFactory::class);
    $copilotCli = new CopilotCli($strategyFactory);

    $config = $copilotCli->systemDetectionConfig(Platform::Darwin);

    expect($config)->toHaveKey('command')
        ->and($config['command'])->toBe('command -v copilot');
});

test('CopilotCli project detection config checks for copilot-instructions.md', function (): void {
    $strategyFactory = Mockery::mock(DetectionStrategyFactory::class);
    $copilotCli = new CopilotCli($strategyFactory);

    $config = $copilotCli->projectDetectionConfig();

    expect($config)->toHaveKey('files')
        ->and($config['files'])->toContain('.github/copilot-instructions.md');
});

test('CopilotCli uses FILE installation strategy', function (): void {
    $strategyFactory = Mockery::mock(DetectionStrategyFactory::class);
    $copilotCli = new CopilotCli($strategyFactory);

    expect($copilotCli->mcpInstallationStrategy())
        ->toBe(McpInstallationStrategy::FILE);
});

test('CopilotCli mcpServerConfig returns correct structure', function (): void {
    $strategyFactory = Mockery::mock(DetectionStrategyFactory::class);
    $copilotCli = new CopilotCli($strategyFactory);

    $config = $copilotCli->mcpServerConfig('php', ['artisan', 'boost:mcp']);

    expect($config)->toMatchArray([
        'type' => 'local',
        'command' => 'php',
        'args' => ['artisan', 'boost:mcp'],
        'tools' => ['*'],
    ]);
});

test('CopilotCli uses other commands as-is', function (): void {
    $strategyFactory = Mockery::mock(DetectionStrategyFactory::class);
    $copilotCli = new CopilotCli($strategyFactory);

    expect($copilotCli->convertCommandToPhpPath('/usr/bin/php8.3'))->toBe('/usr/bin/php8.3')
        ->and($copilotCli->convertCommandToPhpPath('php'))->toBe('php');
});
