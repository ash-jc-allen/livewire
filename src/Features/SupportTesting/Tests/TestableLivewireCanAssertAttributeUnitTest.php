<?php

namespace Livewire\Features\SupportTesting\Tests;

use Livewire\Attributes\Computed;
use Livewire\Attributes\Defer;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Livewire;
use PHPUnit\Framework\ExpectationFailedException;
use Tests\TestComponent;

class TestableLivewireCanAssertAttributeUnitTest extends \Tests\TestCase
{
    function test_can_assert_component_has_attribute()
    {
        Livewire::test(AttributeComponent::class)
            ->assertComponentHasAttribute(Defer::class);
    }

    function test_can_assert_method_has_attribute()
    {
        Livewire::test(AttributeComponent::class)
            ->assertMethodHasAttribute('computedProperty', Computed::class);
    }

    function test_can_assert_property_has_attribute()
    {
        Livewire::test(AttributeComponent::class)
            ->assertPropertyHasAttribute('urlProperty', Url::class);
    }

    function test_can_assert_properties_has_attribute()
    {
        Livewire::test(AttributeComponent::class)
            ->assertPropertyHasAttribute([
                'lockedProperty',
                'anotherLockedProperty',
            ], Locked::class);
    }

    function test_assertion_fails_if_property_does_not_have_expected_attribute()
    {
        $this->expectException(ExpectationFailedException::class);
        $this->expectExceptionMessage('Property [propertyWithNoAttribute] does not have attribute [Livewire\Attributes\Locked]');

        Livewire::test(AttributeComponent::class)
            ->assertPropertyHasAttribute('propertyWithNoAttribute', Locked::class);
    }
}

#[Defer]
class AttributeComponent extends TestComponent
{
    #[Locked]
    public $lockedProperty;

    #[Locked]
    public $anotherLockedProperty;

    #[Url]
    public $urlProperty;

    public $propertyWithNoAttribute;

    #[Computed]
    public function computedProperty()
    {
        return 1;
    }

    function render()
    {
        return view('null-view');
    }
}
