# Own Code!!
import sqlite3

# Connect to database
con = sqlite3.connect("student.db")

# Create cursor
cur = con.cursor()

# Create table
cur.execute("""
CREATE TABLE IF NOT EXISTS student(
    id INTEGER PRIMARY KEY,
    name TEXT,
    age INTEGER,
    course TEXT
)
""")

print("Table created successfully!")

# Insert records
cur.execute("INSERT INTO student VALUES(1, 'Akash', 20, 'Python')")
cur.execute("INSERT INTO student VALUES(2, 'Rahul', 21, 'Java')")
cur.execute("INSERT INTO student VALUES(3, 'Anu', 19, 'C++')")

con.commit()
print("Records inserted successfully!")

# Display records
print("\nStudent Records:")
cur.execute("SELECT * FROM student")

for row in cur.fetchall():
    print(row)

# Update record
cur.execute("UPDATE student SET age=22 WHERE id=2")
con.commit()
print("\nRecord updated successfully!")

# Display updated records
print("\nAfter Updating:")
cur.execute("SELECT * FROM student")

for row in cur.fetchall():
    print(row)

# Delete record
cur.execute("DELETE FROM student WHERE id=3")
con.commit()
print("\nRecord deleted successfully!")

# Display final records
print("\nFinal Student Records:")
cur.execute("SELECT * FROM student")

for row in cur.fetchall():
    print(row)

# Close connection
con.close()
