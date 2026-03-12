import { test, expect } from '@playwright/test';

test('health endpoint returns ok=true', async ({ request }) => {
  const resp = await request.get('/wp-json/waqqit/v1/health');
  expect(resp.ok()).toBeTruthy();
  const json = await resp.json();
  expect(json.ok).toBeTruthy();
});
