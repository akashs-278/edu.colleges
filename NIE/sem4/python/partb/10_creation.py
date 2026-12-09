# Own Code!!
import pandas as pd

data = { # type: ignore
    "Name": ["Pavithra", "Rahul", "Smita", "Sneha", "Kiran"],
    "Age": [21, 22, 20, 21, 23],
    "Marks": [85, 90, 95, 80, 75],
    "City": ["Mysuru", "Bengaluru", "Mumbai", "Mysuru", "Chennai"]
}

df = pd.DataFrame(data) # type: ignore
df.to_excel("students.xlsx", index=False) # type: ignore

print("students.xlsx created successfully!")