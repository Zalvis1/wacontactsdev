# Bug Fix: Basic Plan Promotion Creation Without Duration Selection

## Issue Summary
When a user selects the "Basic" plan and submits the promotion form without choosing a duration, the system allows the promotion to be created without charging the user's wallet. This occurs because:
- The duration field validation accepts empty strings as valid strings.
- The `calculatePromotionCharge` method returns an amount of 0 for invalid durations.
- No additional charge occurs, and the promotion is created successfully.

## Additional Bug: Plan Switching Issue
When a user selects a different plan first (featured/premium), then switches back to basic plan, the default charge fails because:
- When switching to featured/premium, the hidden duration input is set to '30 days'.
- When switching back to basic, the duration remains '30 days' which is invalid for basic plan.
- This causes the amount calculation to return 0, bypassing the charge.

## Root Cause
- In `PromotionController.php`, the validation rule `'duration' => 'required|string'` passes for empty strings.
- In `User.php`, `calculatePromotionCharge` sets `$amount = $waRates[$duration] ?? 0;`, resulting in 0 for invalid/empty durations.
- The frontend JavaScript defaults to '6 hours' in `getDurationValue()`, but if the form is submitted before the script runs or if the value isn't set, an empty string is sent.

## Proposed Fix
1. **Add Duration Validation in Controller**: Modify `PromotionController.php` to validate that for the "basic" plan, the duration must be one of the valid options.
2. **Ensure Frontend Default**: Update the duration dropdown component to set a default value to prevent empty submissions.
3. **Test the Fix**: Verify that selecting "Basic" without a duration prevents form submission or shows an error.

## Steps to Implement
- [ ] Update `PromotionController.php` to add conditional validation for duration when plan is 'basic'.
- [ ] Modify `promotion-duration-dropdown.blade.php` to set a default selected duration.
- [ ] Test the fix by attempting to create a promotion with "Basic" plan without selecting duration.
- [ ] Ensure existing functionality for "Featured" and "Premium" plans remains intact.
