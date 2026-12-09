<?php

namespace Tests\Unit;

use App\Support\PhoneNumber;
use PHPUnit\Framework\TestCase;

class PhoneNumberTest extends TestCase
{
    public function test_numbers_must_be_exactly_the_right_length_for_the_country(): void
    {
        $this->assertSame('+12125550147', PhoneNumber::toE164('+1 2125550147', 'US'));
        $this->assertSame('+12125550147', PhoneNumber::toE164('2125550147', 'CA'));
        $this->assertNull(PhoneNumber::toE164('+1 212555014', 'US'), 'a digit missing');
        $this->assertNull(PhoneNumber::toE164('+1 21255501471', 'US'), 'an extra digit');
        $this->assertSame('+61412345678', PhoneNumber::toE164('+61 412345678', 'AU'));
        $this->assertSame('+61412345678', PhoneNumber::toE164('0412345678', 'AU'));
        $this->assertNull(PhoneNumber::toE164('+61 41234567', 'AU'));
        $this->assertSame('+13405551234', PhoneNumber::toE164('+1340 5551234', 'VI'));
        $this->assertNull(PhoneNumber::toE164('+1340 555123', 'VI'));
        $this->assertNull(PhoneNumber::toE164('+44 2079460958', 'US'), 'another country\'s number');
    }
}
