#!/usr/bin/env bash
set -euo pipefail

API_BASE="http://localhost:8080/api"
echo "Waiting a few seconds for services to start..."
sleep 5

echo "1) Creating a task..."
create_res=$(curl -s -X POST "$API_BASE/tasks.php" -H "Content-Type: application/json" -d '{"title":"Test from script","description":"created by tests"}')
echo "Create response: $create_res"

echo "2) Listing tasks..."
list_res=$(curl -s "$API_BASE/tasks.php")
echo "List response: $list_res"

id=$(echo "$create_res" | grep -o '"id":[0-9]*' | head -n1 | grep -o '[0-9]*' || true)
if [ -z "$id" ]; then
  echo "Failed to parse created id"
  exit 1
fi
echo "Created id is $id"

echo "3) Marking task done..."
done_res=$(curl -s -X POST "$API_BASE/done.php" -H "Content-Type: application/json" -d "{"id":$id}")
echo "Done response: $done_res"

echo "4) Confirm task not visible in list..."
list_after=$(curl -s "$API_BASE/tasks.php")
echo "List after: $list_after"

if echo "$list_after" | grep -q ""id":$id"; then
  echo "Test failed: task still visible after marking done"
  exit 1
else
  echo "Task successfully marked done and no longer visible — tests passed."
fi
