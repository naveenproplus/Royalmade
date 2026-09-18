# Royalmade Mobile API (Phase 1)

Share this file with the Flutter team. Versioned under `/api/v1`. Office web is separate and is not used by supervisors.

**Base URL (local):** `http://<host>:8000/api/v1`  
Example: `http://127.0.0.1:8000/api/v1` or your LAN IP if the device is on the same network.

**Auth:** Laravel Sanctum personal-access token. Supervisors only. Office users cannot log in here.

---

## Headers

| Header | When | Value |
|---|---|---|
| `Accept` | Always | `application/json` |
| `Content-Type` | JSON bodies | `application/json` |
| `Content-Type` | Attendance punch | `multipart/form-data` (let the HTTP client set the boundary) |
| `Authorization` | All routes except login | `Bearer {token}` |

No CSRF token. Do not send session cookies.

---

## Envelope

Every response is:

```json
{
  "success": true,
  "message": "Logged in successfully.",
  "data": {},
  "meta": null
}
```

| Field | Type | Notes |
|---|---|---|
| `success` | boolean | `true` on 2xx, `false` otherwise |
| `message` | string | Human-readable; show this in toasts |
| `data` | object / array / `null` | Payload |
| `meta` | object / `null` | Pagination or `{ "errors": { ... } }` on validation |

Paginated lists put rows in `data` (array) and paging in `meta`:

```json
{
  "meta": {
    "current_page": 1,
    "per_page": 15,
    "total": 3,
    "last_page": 1
  }
}
```

Query params for lists: `page` (default `1`), `per_page` (default `15`).

---

## HTTP status codes

| Code | Meaning |
|---|---|
| 200 | OK, including check-out |
| 201 | Check-in created |
| 401 | Invalid login, missing/expired token (`Unauthenticated.`) |
| 403 | Inactive supervisor, or non-supervisor token (`Access denied. Supervisor account required.`) |
| 404 | Project not assigned to this supervisor |
| 422 | Validation failed; `meta.errors` has field messages |
| 429 | Rate limited (120 requests / minute / user or IP) |

Treat `success === false` as failure even if you also check the status code.

---

## Who can call these APIs

- Role: **Project Supervisor**
- `user_type`: `supervisor`
- Account must be **active**
- After login, every project/attendance call is scoped to **assigned projects only**
- Empty project list is valid (not assigned yet)

Office Super Admin / Office Employee accounts will get `401 Invalid credentials.` on login.

---

## 1. Login

`POST /api/v1/login`  
Auth: none

Login with **mobile number and password** only. Email is not accepted.

```json
{
  "mobile": "9000000001",
  "password": "Supervisor@123"
}
```

**200**

```json
{
  "success": true,
  "message": "Logged in successfully.",
  "data": {
    "token": "1|xxxxxxxx",
    "token_type": "Bearer",
    "user": {
      "id": 3,
      "name": "Ravi Kumar",
      "email": "ravi.supervisor@royalmade.test",
      "mobile": "9000000001",
      "user_type": "supervisor",
      "image": "http://127.0.0.1:8000/admin_assets/assets/images/logo-sm.png",
      "is_active": true
    },
    "attendance": {
      "allow_away_from_site": false,
      "geofence_meters": 500
    }
  },
  "meta": null
}
```

Store `data.token` and send it as `Authorization: Bearer {token}` on later calls. Tokens do not expire until logout (or server revoke). Multiple devices are allowed (each login issues a new token).

**401** `Invalid credentials.`  
**403** `Your account is inactive.`  
**422** missing or invalid `mobile` or `password`

---

## 2. Logout

`POST /api/v1/logout`  
Auth: Bearer

Body: none (or empty JSON).

Revokes **this** token only. Other device tokens stay valid.

**200** `Logged out successfully.` — `data` is `null`.

---

## 3. Me

`GET /api/v1/me`  
Auth: Bearer

**200**

```json
{
  "success": true,
  "message": "Success",
  "data": {
    "user": {
      "id": 3,
      "name": "Ravi Kumar",
      "email": "ravi.supervisor@royalmade.test",
      "mobile": "9000000001",
      "user_type": "supervisor",
      "image": "http://127.0.0.1:8000/...",
      "is_active": true
    },
    "assigned_projects_count": 2,
    "attendance": {
      "allow_away_from_site": false,
      "geofence_meters": 500
    }
  },
  "meta": null
}
```

---

## 4. Assigned projects

`GET /api/v1/projects`  
Auth: Bearer  
Query: `page`, `per_page`

Returns only projects assigned to the logged-in supervisor, with site and client. Ordered by name.

**200**

```json
{
  "success": true,
  "message": "Assigned projects retrieved.",
  "data": [
    {
      "id": 1,
      "name": "Bhadla 5MW Block A",
      "code": "bhadla-solar-park-bhadla-5mw-block-a",
      "capacity_mw": 5,
      "budget": 185000000,
      "start_date": "2026-04-01",
      "end_date": "2026-12-31",
      "status": "active",
      "status_label": "Active",
      "description": "Utility-scale ground mount at Bhadla Solar Park.",
      "site": {
        "id": 1,
        "name": "Bhadla Solar Park",
        "address": "Bhadla, Phalodi, Jodhpur",
        "latitude": 27.3965,
        "longitude": 71.9502,
        "client": {
          "id": 1,
          "name": "Rajasthan Energy Corp"
        }
      }
    }
  ],
  "meta": {
    "current_page": 1,
    "per_page": 15,
    "total": 2,
    "last_page": 1
  }
}
```

### Project `status`

| Value | Label | Attendance allowed |
|---|---|---|
| `draft` | Draft | No |
| `active` | Active | Yes |
| `on_hold` | On Hold | No |
| `closed` | Closed | No |

Hide or disable punch on anything that is not `active`.

---

## 5. Project detail

`GET /api/v1/projects/{id}`  
Auth: Bearer

Same project object as a list item (including `site.client`).

**404** `Project not found or not assigned to you.` — do not leak other projects.

---

## 6. List my attendance

`GET /api/v1/attendance`  
Auth: Bearer

| Query | Required | Notes |
|---|---|---|
| `project_id` | no | Filter to one assigned project |
| `date` | no | `Y-m-d` (example `2026-09-04`) |
| `page` | no | |
| `per_page` | no | Default 15 |

Only the logged-in supervisor’s rows. Newest date first.

`punch_status`: `checked_in` (check-in only) or `completed` (checked out). `type` is the last punch (`check_in` or `check_out`). `worked_minutes` / `worked_time_label` are `null` until check-out.

**200**

```json
{
  "success": true,
  "message": "Attendance retrieved.",
  "data": [
    {
      "id": 1,
      "project_id": 1,
      "date": "2026-09-04",
      "type": "check_out",
      "punch_status": "completed",
      "check_in": {
        "at": "2026-09-04T09:15:00+05:30",
        "selfie_url": "http://127.0.0.1:8000/storage/attendances/xxxxx.png",
        "latitude": 26.9124,
        "longitude": 75.7873,
        "map_url": "https://www.google.com/maps?q=26.9124,75.7873"
      },
      "check_out": {
        "at": "2026-09-04T17:40:30+05:30",
        "selfie_url": "http://127.0.0.1:8000/storage/attendances/yyyyy.png",
        "latitude": 26.9125,
        "longitude": 75.7874,
        "map_url": "https://www.google.com/maps?q=26.9125,75.7874"
      },
      "worked_minutes": 505,
      "worked_time_label": "8h 25m",
      "project": {
        "id": 1,
        "name": "Bhadla 5MW Block A",
        "code": "bhadla-solar-park-bhadla-5mw-block-a"
      }
    }
  ],
  "meta": {
    "current_page": 1,
    "per_page": 15,
    "total": 1,
    "last_page": 1
  }
}
```

---

## 7. Check in / check out (GPS camera selfie)

`POST /api/v1/attendance`  
Auth: Bearer  
Content-Type: **multipart/form-data** (not JSON)

This is **self-attendance only** (the supervisor), not labour.

One row per **supervisor + project + date**. First punch is **check-in** (`201`). Second punch is **check-out** (`200`). A third punch returns 422.

### Device capture (required)

1. Open the device camera (prefer a GPS/location-tagged capture flow).
2. Take a **live selfie** (do not pick from gallery).
3. Read **latitude and longitude from the same capture moment** (GPS).
4. Upload the image plus those coordinates together.

The backend does not talk to the camera. It only stores what you send and rejects missing photo or coords.

### Form fields

| Field | Type | Rules |
|---|---|---|
| `project_id` | integer | Required. Must be assigned to this supervisor |
| `date` | `Y-m-d` | Required. Today or earlier; **not future** |
| `type` | string | `check_in` or `check_out` |
| `selfie` | file | Required image: `jpeg`, `jpg`, `png`. Max **5 MB** |
| `latitude` | number | **Always required.** `-90` to `90`. From the same GPS-camera capture. |
| `longitude` | number | **Always required.** `-180` to `180`. From the same GPS-camera capture. |

Project must be `active`. Check-out must be after check-in.

### Site geofence (office setting)

Office **Settings → Attendance** controls where a punch is accepted. Latitude and longitude stay mandatory in both modes.

| `data.attendance` (from login / me) | Meaning |
|---|---|
| `allow_away_from_site: true` | Punch is accepted from any GPS location |
| `allow_away_from_site: false` | Punch must be within `geofence_meters` of the **allocated site** lat/long |

If the site has no allocated coordinates and away-from-site is off, the API returns 422.

Use `site.latitude` / `site.longitude` on the project payload to warn the user before they punch.

**201** check-in (`message`: `Checked in successfully.`) — `check_out` is `null`, `punch_status` is `checked_in`.

**200** check-out (`message`: `Checked out successfully.`) — same object as list items, with `worked_minutes` filled.

```json
{
  "success": true,
  "message": "Checked in successfully.",
  "data": {
    "id": 1,
    "project_id": 1,
    "date": "2026-09-04",
    "type": "check_in",
    "punch_status": "checked_in",
    "check_in": {
      "at": "2026-09-04T09:15:00+05:30",
      "selfie_url": "http://127.0.0.1:8000/storage/attendances/xxxxx.png",
      "latitude": 26.9124,
      "longitude": 75.7873,
      "map_url": "https://www.google.com/maps?q=26.9124,75.7873"
    },
    "check_out": null,
    "worked_minutes": null,
    "worked_time_label": null,
    "project": {
      "id": 1,
      "name": "Bhadla 5MW Block A",
      "code": "bhadla-solar-park-bhadla-5mw-block-a"
    }
  },
  "meta": null
}
```

**422 examples** (`message` is the first field error; details in `meta.errors`)

| `message` | Cause |
|---|---|
| `A GPS camera selfie is required.` | Missing `selfie` |
| `Latitude from the selfie capture is required.` | Missing `latitude` |
| `Longitude from the selfie capture is required.` | Missing `longitude` |
| `You are not assigned to this project.` | Wrong `project_id` |
| `Attendance can only be marked for active projects.` | Draft / on hold / closed |
| `Already checked in.` | `type=check_in` but a row already exists |
| `Check in first.` | `type=check_out` with no check-in |
| `Already checked out.` | Second check-out for the same day/project |
| `Check-out time must be after check-in.` | Clock/time invalid vs check-in |
| `You are {n} m away from the allocated site...` | Geofence on and GPS is outside `geofence_meters` |
| `This site has no allocated location...` | Geofence on but site lat/long not set |

---

## Flutter / Dart sketch

```dart
final login = await dio.post('/api/v1/login', data: {
  'mobile': mobile,
  'password': password,
});
final token = login.data['data']['token'];
dio.options.headers['Authorization'] = 'Bearer $token';
dio.options.headers['Accept'] = 'application/json';

final form = FormData.fromMap({
  'project_id': projectId,
  'date': '2026-09-04', // DateTime.now() as yyyy-MM-dd
  'type': 'check_in', // or 'check_out'
  'latitude': lat,
  'longitude': lng,
  'selfie': await MultipartFile.fromFile(
    selfiePath,
    filename: 'selfie.jpg',
  ),
});
await dio.post('/api/v1/attendance', data: form);
```

On **401**, clear the token and send the user to login.

---

## Local demo accounts (seed data)

Password for all supervisors: `Supervisor@123`

| Name | Mobile (login) | Assigned (attendance only if Active) |
|---|---|---|
| Ravi Kumar | `9000000001` | Bhadla 5MW (**active**), Kota 0.75MW (**active**) |
| Suresh Singh | `9000000002` | Bhadla 5MW (**active**), Phalodi 2MW (**draft**), Jaipur 0.5MW (**active**) |
| Meena Yadav | `9000000003` | Udaipur 1MW (**on hold**), Kota 0.75MW (**active**) |

Use Ravi or Suresh against an **active** project for the first punch test.

Physical device: use the machine LAN IP, not `127.0.0.1`. Android emulator: `http://10.0.2.2:8000/api/v1`. iOS simulator: `http://127.0.0.1:8000/api/v1`.

---

## cURL

Replace `BASE` and `TOKEN`.

```bash
# Login
curl -X POST "$BASE/login" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"mobile":"9000000001","password":"Supervisor@123"}'

# Projects
curl "$BASE/projects" -H "Accept: application/json" -H "Authorization: Bearer TOKEN"

# Check in
curl -X POST "$BASE/attendance" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer TOKEN" \
  -F "project_id=1" \
  -F "date=2026-09-04" \
  -F "type=check_in" \
  -F "latitude=26.9124" \
  -F "longitude=75.7873" \
  -F "selfie=@/path/to/selfie.jpg"

# Check out
curl -X POST "$BASE/attendance" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer TOKEN" \
  -F "project_id=1" \
  -F "date=2026-09-04" \
  -F "type=check_out" \
  -F "latitude=26.9124" \
  -F "longitude=75.7873" \
  -F "selfie=@/path/to/selfie.jpg"
```

---

## Out of Phase 1 (do not build against these yet)

BOM/BOQ, procurement, inventory, labour, daily progress, site photos, vehicles, safety, expenses, billing, reports, notifications, offline sync, FCM.

Later phases will add endpoints under the same `/api/v1` prefix and the same envelope. This file will be updated then.
