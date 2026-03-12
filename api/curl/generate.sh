# Requires logged-in WordPress session cookie if called against a protected endpoint.
curl -s -X POST http://localhost:8080/wp-json/waqqit/v1/generate   -H "Content-Type: application/json"   --data '{
    "date_ymd": "2026-03-09",
    "sleep_start": "23:00",
    "sleep_end": "06:00",
    "tasks": [
      {"title": "Deep work", "duration": 90, "priority": 3},
      {"title": "Review notes", "duration": 45, "priority": 2}
    ]
  }'
