#include <iostream>
#include <string>
using namespace std;

const int MAX_SIZE = 5;

struct Participant {
    int id;
    string name;
};

struct WaitingQueue {
    Participant items[MAX_SIZE];
    int front;
    int rear;
    int count;
};

void initializeQueue(WaitingQueue &queue) {
    queue.front = 0;
    queue.rear = -1;
    queue.count = 0;
}

bool isEmpty(const WaitingQueue &queue) {
    return queue.count == 0;
}

bool isFull(const WaitingQueue &queue) {
    return queue.count == MAX_SIZE;
}

void enqueue(WaitingQueue &queue) {
    if (isFull(queue)) {
        cout << "Queue is full. No more participants can wait.\n";
        return;
    }

    Participant participant;
    cout << "Enter participant ID: ";
    cin >> participant.id;
    cin.ignore();
    cout << "Enter participant name: ";
    getline(cin, participant.name);

    queue.rear = (queue.rear + 1) % MAX_SIZE;
    queue.items[queue.rear] = participant;
    queue.count++;
    cout << participant.name << " added to the waiting queue.\n";
}

void dequeue(WaitingQueue &queue) {
    if (isEmpty(queue)) {
        cout << "Queue is empty.\n";
        return;
    }

    Participant removed = queue.items[queue.front];
    queue.front = (queue.front + 1) % MAX_SIZE;
    queue.count--;
    cout << removed.name << " (ID " << removed.id << ") served (FIFO).\n";
}

void displayQueue(const WaitingQueue &queue) {
    if (isEmpty(queue)) {
        cout << "Waiting queue is empty.\n";
        return;
    }

    cout << "Waiting Queue (front to rear):\n";
    int index = queue.front;
    for (int i = 0; i < queue.count; i++) {
        cout << i + 1 << ". " << queue.items[index].name
             << " (ID: " << queue.items[index].id << ")\n";
        index = (index + 1) % MAX_SIZE;
    }
}

void showFront(const WaitingQueue &queue) {
    if (isEmpty(queue)) {
        cout << "There is no participant at the front.\n";
        return;
    }
    cout << "Front participant: " << queue.items[queue.front].name
         << " (ID: " << queue.items[queue.front].id << ")\n";
}

int main() {
    WaitingQueue queue;
    initializeQueue(queue);
    int choice;

    do {
        cout << "\n=== Workshop Registration Waiting Queue ===\n";
        cout << "1. Enqueue participant\n";
        cout << "2. Dequeue participant\n";
        cout << "3. Display waiting queue\n";
        cout << "4. Show front participant\n";
        cout << "5. Check queue empty\n";
        cout << "6. Check queue full\n";
        cout << "7. Exit\n";
        cout << "Enter choice: ";
        cin >> choice;

        switch (choice) {
            case 1: enqueue(queue); break;
            case 2: dequeue(queue); break;
            case 3: displayQueue(queue); break;
            case 4: showFront(queue); break;
            case 5: cout << (isEmpty(queue) ? "Queue is empty.\n" : "Queue is not empty.\n"); break;
            case 6: cout << (isFull(queue) ? "Queue is full.\n" : "Queue is not full.\n"); break;
            case 7: cout << "Goodbye!\n"; break;
            default: cout << "Invalid choice. Try again.\n";
        }
    } while (choice != 7);

    return 0;
}
