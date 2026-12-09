<?php

namespace PowerComponents\Partials;

use Livewire\Livewire;
use Livewire\Mechanisms\DataStore;

class DataStoreOverride extends DataStore
{
    public function get($instance, $key, $default = null): mixed
    {
        $native = parent::get($instance, $key, $default);

        if ($key !== 'skipRender' || ! Livewire::isLivewireRequest()) {
            return $native;
        }

        try {
            $partialsHook = app(PartialsHook::class);

            $partialsHook->setComponent($instance);

            // Keep the native value: skipRender($html) stores the lazy placeholder HTML in this flag.
            return $native ?: $partialsHook->shouldSkipRender();
        } catch (\Throwable) {
            return $native;
        }
    }
}
