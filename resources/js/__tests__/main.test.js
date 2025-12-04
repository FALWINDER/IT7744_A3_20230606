/**
 * @jest-environment jsdom
 */
import { initializeFormValidation } from '../main';

describe('Form Validation', () => {
  // Mock window.alert before each test
  beforeAll(() => {
    jest.spyOn(window, 'alert').mockImplementation(() => {});
  });

  afterAll(() => {
    jest.restoreAllMocks();
  });

  beforeEach(() => {
    document.body.innerHTML = `
      <form>
        <input type="text" id="requiredInput" required />
        <input type="email" id="emailInput" />
        <input type="password" id="passwordInput" />
        <button type="submit">Submit</button>
      </form>
    `;
    initializeFormValidation();
  });

  test('adds is-invalid class to empty required inputs', () => {
    const form = document.querySelector('form');
    const requiredInput = document.getElementById('requiredInput');

    form.dispatchEvent(new Event('submit'));

    expect(requiredInput.classList.contains('is-invalid')).toBe(true);
    expect(requiredInput.nextElementSibling.textContent).toBe('This field is required.');
  });

  test('adds is-invalid class to invalid email inputs', () => {
    const form = document.querySelector('form');
    const emailInput = document.getElementById('emailInput');
    emailInput.value = 'invalid-email';

    form.dispatchEvent(new Event('submit'));

    expect(emailInput.classList.contains('is-invalid')).toBe(true);
    expect(emailInput.nextElementSibling.textContent).toBe('Please enter a valid email address.');
  });

  

  test('removes is-invalid class and error message for valid inputs', () => {
    const form = document.querySelector('form');
    const requiredInput = document.getElementById('requiredInput');
    const emailInput = document.getElementById('emailInput');
    const passwordInput = document.getElementById('passwordInput');

    // Make them invalid first
    requiredInput.value = ''; // Empty required field
    emailInput.value = 'invalid-email'; // Invalid email
    passwordInput.value = 'short'; // Short password

    form.dispatchEvent(new Event('submit'));

    // Check that error messages exist and inputs are invalid
    const requiredError = requiredInput.nextElementSibling;
    const emailError = emailInput.nextElementSibling;

    expect(requiredInput.classList.contains('is-invalid')).toBe(true);
    expect(requiredError).not.toBeNull();
    expect(requiredError.classList.contains('text-danger')).toBe(true);

    expect(emailInput.classList.contains('is-invalid')).toBe(true);
    expect(emailError).not.toBeNull();
    expect(emailError.classList.contains('text-danger')).toBe(true);

    // Then make them valid
    requiredInput.value = 'valid';
    emailInput.value = 'test@example.com';
    passwordInput.value = 'longenoughpassword'; // This value doesn't matter for client-side validation now

    form.dispatchEvent(new Event('submit'));

    expect(requiredInput.classList.contains('is-invalid')).toBe(false);
    expect(document.body.contains(requiredError)).toBe(false); // Assert error element is removed
    expect(emailInput.classList.contains('is-invalid')).toBe(false);
    expect(document.body.contains(emailError)).toBe(false); // Assert error element is removed
    // No client-side validation for password length, so no is-invalid class to remove
    expect(passwordInput.classList.contains('is-invalid')).toBe(false);
  });
});
