# Order Processor Requirements

## Overview
The order processor calculates the final total based on items and coupons.

## Rules
1. **Basic Validation:** Items must have a price and quantity.
2. **Bulk Discount:** If the total exceeds $100, apply a 10% discount.
3. **Coupons:** The code 'WELCOME20' subtracts $20 from the total.
4. **Gold Members (MISSING IN CODE):** If the user is a "Gold Member", they should receive free shipping. Currently, shipping logic is missing entirely.