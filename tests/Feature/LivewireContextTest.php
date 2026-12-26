<?php

namespace Tests\Feature;

use Livewire\Component;
use Livewire\Livewire;
use Livewire\Mechanisms\ExtendBlade\ExtendBlade;

class LivewireContextTest extends Component
{
    public bool $fail = false;

    public function refreshRows(bool $fail = false): void
    {
        $this->fail = $fail;

        partials($this)->partial('rows', 'context-rows');
    }

    public function render()
    {
        return view('context-table');
    }
}

function rowsMarkup(string $html): string
{
    preg_match('/<tbody.*<\/tbody>/s', $html, $match);

    return preg_replace('/\s+/', '', $match[0]);
}

// With markers only in the full render, a morph between the two takes the first rows out of the page and Alpine leaves them dead.
it('renders a partial with the same markup as the full render', function () {
    $test = Livewire::test(LivewireContextTest::class);
    $full = rowsMarkup($test->html());

    $partial = rowsMarkup(data_get($test->call('refreshRows')->effects, 'partialFragments.rows'));

    expect($full)->toContain('<!--[ifBLOCK]>')
        ->and($partial)->toBe($full);
});

it('leaves the Livewire context when a partial fails to render', function () {
    $test = Livewire::test(LivewireContextTest::class);

    expect(fn () => $test->call('refreshRows', true))->toThrow('broken partial')
        ->and(ExtendBlade::isRenderingLivewireComponent())->toBeFalse();
});
