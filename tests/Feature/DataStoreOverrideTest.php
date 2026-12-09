<?php

use Livewire\Attributes\Renderless;
use Livewire\Component;
use Livewire\Livewire;
use PowerComponents\Partials\DataStoreOverride;
use PowerComponents\Partials\PartialsHook;

class DummyComponentForDataStore extends Component
{
    public function render()
    {
        return '<div>Dummy</div>';
    }
}

it('tests DataStoreOverride when not a livewire request', function () {
    $store = new DataStoreOverride;
    $instance = new DummyComponentForDataStore;

    $store->set($instance, 'skipRender', 'some-value');
    expect($store->get($instance, 'skipRender'))->toBe('some-value');
});

it('tests DataStoreOverride during livewire request', function () {
    $store = new DataStoreOverride;
    $instance = new DummyComponentForDataStore;

    request()->headers->set('X-Livewire', 'true');

    $store->set($instance, 'skipRender', 'some-value');

    app()->bind(PartialsHook::class, function () {
        throw new Exception('Test exception');
    });

    expect($store->get($instance, 'skipRender'))->toBe('some-value');

    request()->headers->remove('X-Livewire');
    app()->forgetInstance(PartialsHook::class);
});

class SkipsRenderComponent extends Component
{
    public function save(): void
    {
        $this->skipRender();
    }

    #[Renderless]
    public function renderless(): void {}

    public function placeholder(): void
    {
        $this->skipRender('<div>placeholder</div>');
    }

    public function render()
    {
        return '<div>rendered</div>';
    }
}

it('respects native skipRender in components without partials', function (string $method) {
    $component = Livewire::test(SkipsRenderComponent::class)->call($method);

    expect($component->effects['html'] ?? null)->toBeNull();
})->with(['save', 'renderless']);

it('keeps the html passed to skipRender', function () {
    $component = Livewire::test(SkipsRenderComponent::class)->call('placeholder');

    expect($component->effects['html'] ?? null)->toContain('placeholder');
});
