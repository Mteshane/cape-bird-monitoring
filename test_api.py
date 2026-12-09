import requests

url = "http://localhost:8000"

# Test GET
response = requests.get(url + "/get.php", timeout=10)
print("GET test:", response.status_code)

# Test species filtering
response = requests.get(
    url + "/get.php",
    params={"species": "Cape Sparrow"},
    timeout=10
)

print("Filter test:", response.status_code)

response.raise_for_status()
records = response.json()

print("Matching records:", len(records))
print("Filter correct:", bool(records) and all(
    r["species_name"] == "Cape Sparrow"
    for r in records
))

# Test invalid input
data = {
    "species_name": "Cape Sparrow",
    "site": "UCT",
    "observation_date": "2026-12-09",
    "bird_count": -10,
    "observer": "Sanele"
}

response = requests.post(
    url + "/post.php",
    json=data,
    timeout=10
)

print("Invalid input test:", response.status_code)
print(response.text)