<?PHP
	abstract class Vehicle{
		protected $vehicleId;
		protected $baseFare;
		
		public function __construct($vehicleId, $baseFare){
			$this->vehicleId = $vehicleId;
			$this->baseFare = $baseFare;
		}
		
		abstract public function calculateFare($distance);
		
	}
	
	class Taxi extends Vehicle{
		
		public function calculateFare($distance){
			return $this->baseFare + ($distance * 2);
		}
	}
	class Train extends Vehicle{
		
		public function calculateFare($distance){
			return $this->baseFare + ($distance * 2);
		}
	}

	
	class User{
		private $name;
		private $email;
		private $walletBalance;
		
		public function __construct ($name, $email, $walletBalance){
			$this->name = $name;
			$this->email = $email;
			$this->walletBalance = $walletBalance;
		}
		public function name(){
			return $this->name;
		}
		public function email(){
			return $this->email;
		}
		public function walletBalance(){
			return $this->walletBalance;
		}
		public function deductFunds($amount){
			if($amount > $this->walletBalance){
				throw new Exception('Money not available');
			}
			else{
				$this->walletBalance -= $amount;
			}
		}
	}
	
	
	interface paymentGatewayInterface{
		public function processPayment(User $user, $amount);
	}
	
	trait TransactionLogger{
		public function logTransaction($message){
			file_put_contents('transaction.txt', $message . PHP_EOL, FILE_APPEND);
		}
		//5. use transactionlogger in Class DigitalWalletPayment. APPEND file put contents 
	}
	
	Class DigitalWalletPayment implements paymentGatewayInterface{
		use TransactionLogger; 
		
		public function processPayment(User $user, $amount){
			$user->deductFunds($amount);
			
			$this->logTransaction("Payment Successfully Done " . $user->name() . " Amount : " . $amount );
			
			echo "Payment of" . $amount . "is done Successfully";
		}
	}
	//Vehicle
	$taxi= new Taxi('TAXI-201' , 5);
	$train= new Train('TRAIN-201' , 5);
	//fare
	$fare = $train->calculateFare(10);
	echo 'Train Fare is Rs ' . $fare . " for 10 km <br>";
	//User
	$user = new User("Raj" , "raj@gmail.com" , 50);
	echo 'Name : ' . $user->name() . '<br>';
	echo 'Wallet Balance : ' . $user->walletBalance() . "<br>";
	//payment process
	$paymentProcessor = new DigitalWalletPayment(); 
	
	try {
		$paymentProcessor->processPayment($user, $fare);
		
		echo 'remaining balance is ' . $user->walletBalance();
	}catch(Exception $e){
		echo 'Payment Failed : ' . $e->getMessage();
	}
?>